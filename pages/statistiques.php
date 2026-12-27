<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Statistiques";
$db = Database::getInstance();

$stats = getStatsGlobales();

// Répartition par statut
$parStatut = $db->fetchAll("SELECT statut_verification, COUNT(*) as total FROM informations GROUP BY statut_verification ORDER BY total DESC");

// Par catégorie
$parCat = $db->fetchAll("SELECT c.nom, COUNT(i.id) as total FROM categories c LEFT JOIN informations i ON i.categorie_id = c.id GROUP BY c.id ORDER BY total DESC");

// Par réseau social
$parReseau = $db->fetchAll("SELECT reseau_social, COUNT(*) as total FROM informations GROUP BY reseau_social ORDER BY total DESC");

// Par province
$parProvince = $db->fetchAll("SELECT province_rdc, COUNT(*) as total FROM informations WHERE province_rdc IS NOT NULL AND province_rdc != '' GROUP BY province_rdc ORDER BY total DESC LIMIT 10");

// Évolution mensuelle (6 derniers mois)
$evolution = $db->fetchAll("
    SELECT DATE_FORMAT(date_soumission, '%Y-%m') as mois, COUNT(*) as total
    FROM informations
    WHERE date_soumission >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY mois ORDER BY mois ASC
");

// Métriques vérificateurs
$verifs = $db->fetchAll("
    SELECT u.prenom, u.nom, COUNT(i.id) as total_verif
    FROM utilisateurs u
    JOIN informations i ON i.verificateur_id = u.id
    WHERE u.role IN ('verificateur','admin')
    GROUP BY u.id ORDER BY total_verif DESC LIMIT 5
");

// Données chart
$statuts = [];
foreach ($parStatut as $s) { $statuts[$s['statut_verification']] = $s['total']; }

include __DIR__ . '/../includes/header.php';
?>

<div class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Accueil</a></li>
            <li class="breadcrumb-item active">Statistiques</li>
        </ol></nav>
        <h1 class="h3 mt-2 mb-1"><i class="fas fa-chart-bar me-2 text-primary"></i>Statistiques de la plateforme</h1>
        <p class="text-muted mb-0">Données en temps réel sur la désinformation en RDC</p>
    </div>
</div>

<div class="container py-5">
    <!-- Cartes stats principales -->
    <div class="row g-3 mb-5">
        <?php
        $cards = [
            ['value'=>$stats['total'],       'label'=>'Total analyses', 'icon'=>'fas fa-database',       'color'=>'#2563a8', 'border'=>'primary'],
            ['value'=>$stats['fausses'],      'label'=>'Fausses infos',  'icon'=>'fas fa-times-circle',   'color'=>'#e74c3c', 'border'=>'danger'],
            ['value'=>$stats['vraies'],       'label'=>'Vraies infos',   'icon'=>'fas fa-check-circle',   'color'=>'#27ae60', 'border'=>'success'],
            ['value'=>$stats['trompeuses'],   'label'=>'Trompeuses',     'icon'=>'fas fa-exclamation-circle', 'color'=>'#fd7e14','border'=>'warning'],
            ['value'=>$stats['en_attente'],   'label'=>'En attente',     'icon'=>'fas fa-clock',          'color'=>'#f39c12', 'border'=>'warning'],
            ['value'=>$stats['utilisateurs'], 'label'=>'Membres',        'icon'=>'fas fa-users',          'color'=>'#6f42c1', 'border'=>'secondary'],
            ['value'=>$stats['total_vues'] ?: 0,'label'=>'Total vues',   'icon'=>'fas fa-eye',            'color'=>'#17a2b8', 'border'=>'info'],
            ['value'=>$stats['verifiees'],    'label'=>'Vérifiées',      'icon'=>'fas fa-user-check',     'color'=>'#20c997', 'border'=>'success'],
        ];
        foreach ($cards as $c):
        ?>
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="stat-card" style="border-bottom-color:<?= $c['color'] ?>">
                <div class="stat-icon" style="background:<?= $c['color'] ?>22">
                    <i class="<?= $c['icon'] ?>" style="color:<?= $c['color'] ?>"></i>
                </div>
                <div class="stat-value" style="color:<?= $c['color'] ?>" data-counter="<?= $c['value'] ?>"><?= number_format($c['value']) ?></div>
                <div class="stat-label"><?= $c['label'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <!-- Répartition par statut (donut) -->
        <div class="col-md-5">
            <div class="chart-container">
                <div class="chart-title"><i class="fas fa-chart-pie me-2 text-primary"></i>Répartition par verdict</div>
                <canvas id="chartStatuts" height="280"
                    data-vrai="<?= $statuts['vrai']??0 ?>"
                    data-faux="<?= $statuts['faux']??0 ?>"
                    data-trompeur="<?= $statuts['trompeur']??0 ?>"
                    data-partiel="<?= $statuts['partiellement_vrai']??0 ?>"
                    data-nonverif="<?= $statuts['non_verifie']??0 ?>"
                    data-attente="<?= $statuts['en_attente']??0 ?>"></canvas>
            </div>
        </div>

        <!-- Évolution mensuelle -->
        <div class="col-md-7">
            <div class="chart-container">
                <div class="chart-title"><i class="fas fa-chart-line me-2 text-danger"></i>Évolution des soumissions (6 mois)</div>
                <canvas id="chartEvolution" height="280"
                    data-labels='<?= json_encode(array_column($evolution, 'mois')) ?>'
                    data-values='<?= json_encode(array_column($evolution, 'total')) ?>'></canvas>
            </div>
        </div>

        <!-- Par catégorie -->
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title"><i class="fas fa-th-large me-2 text-success"></i>Par catégorie</div>
                <canvas id="chartCategories" height="300"
                    data-labels='<?= json_encode(array_column($parCat, 'nom')) ?>'
                    data-values='<?= json_encode(array_column($parCat, 'total')) ?>'></canvas>
            </div>
        </div>

        <!-- Par réseau social -->
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title"><i class="fas fa-share-alt me-2 text-info"></i>Par réseau social</div>
                <canvas id="chartReseaux" height="300"></canvas>
            </div>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('chartReseaux');
                if (ctx && typeof Chart !== 'undefined') {
                    new Chart(ctx, {
                        type: 'polarArea',
                        data: {
                            labels: <?= json_encode(array_column($parReseau, 'reseau_social')) ?>,
                            datasets: [{ data: <?= json_encode(array_column($parReseau, 'total')) ?>,
                                backgroundColor: ['rgba(24,119,242,0.7)','rgba(29,161,242,0.7)','rgba(37,211,102,0.7)','rgba(255,0,0,0.7)','rgba(110,66,193,0.7)','rgba(255,64,129,0.7)','rgba(108,117,125,0.7)']
                            }]
                        },
                        options: { responsive: true, plugins: { legend: { position: 'right', labels: { font: { size: 11 } } } } }
                    });
                }
            });
            </script>
        </div>

        <!-- Tableau des provinces -->
        <?php if (!empty($parProvince)): ?>
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title"><i class="fas fa-map-marker-alt me-2 text-warning"></i>Top provinces touchées</div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-dark"><tr><th>Province</th><th>Nb. infos</th><th>%</th></tr></thead>
                        <tbody>
                        <?php foreach ($parProvince as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['province_rdc']) ?></td>
                            <td><strong><?= $p['total'] ?></strong></td>
                            <td>
                                <div class="progress" style="height:8px;width:80px">
                                    <div class="progress-bar bg-danger" style="width:<?= $stats['total'] > 0 ? round($p['total']/$stats['total']*100) : 0 ?>%"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Top vérificateurs -->
        <?php if (!empty($verifs)): ?>
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title"><i class="fas fa-user-check me-2 text-success"></i>Top vérificateurs</div>
                <?php foreach ($verifs as $i => $v): ?>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:32px;height:32px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0">
                        <?= $i+1 ?>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold"><?= htmlspecialchars($v['prenom'] . ' ' . $v['nom']) ?></div>
                        <div class="progress" style="height:6px;margin-top:4px">
                            <?php $maxVerif = max(array_column($verifs, 'total_verif'), 1); ?>
                            <div class="progress-bar bg-success" style="width:<?= round($v['total_verif']/$maxVerif*100) ?>%"></div>
                        </div>
                    </div>
                    <span class="badge bg-success"><?= $v['total_verif'] ?> vérif.</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
