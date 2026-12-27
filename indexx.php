<?php
require_once __DIR__ . '/../includes/auth.php';
$auth = new Auth();
$auth->requireVerificateur();

$db = Database::getInstance();
$stats = getStatsGlobales();

// Dernières soumissions
$recentes = $db->fetchAll("
    SELECT i.*, c.nom as cat_nom, u.nom as auteur_nom, u.prenom as auteur_prenom
    FROM informations i
    LEFT JOIN categories c ON i.categorie_id = c.id
    LEFT JOIN utilisateurs u ON i.auteur_soumission = u.id
    ORDER BY i.date_soumission DESC LIMIT 8
");

// Signalements récents
$signalements = $db->fetchAll("
    SELECT s.*, i.titre as info_titre, i.slug as info_slug
    FROM signalements s
    JOIN informations i ON s.information_id = i.id
    WHERE s.statut = 'nouveau'
    ORDER BY s.date_signalement DESC LIMIT 5
");

// Commentaires en attente
$commentairesEnAttente = $db->count("SELECT COUNT(*) FROM commentaires WHERE statut = 'en_attente'");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord | Admin FakeChecker RDC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/public/css/style.css">
</head>
<body>
<!-- Sidebar -->
<?php include __DIR__ . '/includes/sidebar.php'; ?>

<!-- Contenu principal -->
<div class="admin-content">
    <!-- Topbar -->
    <?php include __DIR__ . '/includes/topbar.php'; ?>

    <div class="p-4">
        <!-- Titre -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Tableau de bord</h4>
                <p class="text-muted mb-0">Bienvenue, <?= htmlspecialchars($_SESSION['user_prenom'] ?? '') ?> ! Voici un aperçu de la plateforme.</p>
            </div>
            <a href="<?= SITE_URL ?>/pages/soumettre.php" class="btn btn-danger">
                <i class="fas fa-plus me-1"></i>Nouvelle soumission
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <?php
            $adminCards = [
                ['val'=>$stats['total'],      'label'=>'Total infos',      'icon'=>'fas fa-database',     'color'=>'#2563a8', 'bg'=>'rgba(37,99,168,0.1)',  'link'=>'informations.php'],
                ['val'=>$stats['en_attente'], 'label'=>'En attente',       'icon'=>'fas fa-clock',        'color'=>'#f39c12', 'bg'=>'rgba(243,156,18,0.1)', 'link'=>'informations.php?statut=en_attente'],
                ['val'=>$stats['fausses'],    'label'=>'Fausses infos',    'icon'=>'fas fa-times-circle', 'color'=>'#e74c3c', 'bg'=>'rgba(231,76,60,0.1)',  'link'=>'informations.php?statut=faux'],
                ['val'=>$stats['vraies'],     'label'=>'Vraies infos',     'icon'=>'fas fa-check-circle', 'color'=>'#27ae60', 'bg'=>'rgba(39,174,96,0.1)',  'link'=>'informations.php?statut=vrai'],
                ['val'=>$stats['utilisateurs'],'label'=>'Utilisateurs',   'icon'=>'fas fa-users',        'color'=>'#6f42c1', 'bg'=>'rgba(111,66,193,0.1)', 'link'=>'utilisateurs.php'],
                ['val'=>$commentairesEnAttente,'label'=>'Commentaires',   'icon'=>'fas fa-comments',     'color'=>'#17a2b8', 'bg'=>'rgba(23,162,184,0.1)', 'link'=>'commentaires.php'],
            ];
            foreach ($adminCards as $c):
            ?>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <a href="<?= $c['link'] ?>" class="text-decoration-none">
                    <div class="stat-card" style="border-bottom-color:<?= $c['color'] ?>">
                        <div class="stat-icon" style="background:<?= $c['bg'] ?>">
                            <i class="<?= $c['icon'] ?>" style="color:<?= $c['color'] ?>"></i>
                        </div>
                        <div class="stat-value" style="color:<?= $c['color'] ?>"><?= number_format($c['val']) ?></div>
                        <div class="stat-label"><?= $c['label'] ?></div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">
            <!-- Dernières soumissions -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-primary"></i>Dernières soumissions</h6>
                        <a href="informations.php" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr><th>Titre</th><th>Statut</th><th>Réseau</th><th>Date</th><th>Actions</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentes as $info): 
                                        $s = getStatutInfo($info['statut_verification']);
                                    ?>
                                    <tr>
                                        <td style="max-width:250px">
                                            <div class="text-truncate fw-semibold small"><?= htmlspecialchars($info['titre']) ?></div>
                                            <small class="text-muted"><?= $info['cat_nom'] ?? 'Non catégorisé' ?></small>
                                        </td>
                                        <td><span class="badge-statut badge-<?= $s['class'] ?>"><i class="<?= $s['icon'] ?>"></i> <?= $s['label'] ?></span></td>
                                        <td><small><?= $info['reseau_social'] ?></small></td>
                                        <td><small class="text-muted"><?= timeAgo($info['date_soumission']) ?></small></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>" class="btn btn-xs btn-outline-secondary" target="_blank" title="Voir"><i class="fas fa-eye"></i></a>
                                                <a href="verifier.php?id=<?= $info['id'] ?>" class="btn btn-xs btn-outline-primary" title="Vérifier"><i class="fas fa-check"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Signalements + activité -->
            <div class="col-lg-4">
                <!-- Signalements récents -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-flag me-2 text-danger"></i>Signalements</h6>
                        <a href="signalements.php" class="btn btn-sm btn-outline-danger">Voir tout</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($signalements)): ?>
                        <div class="text-center py-3 text-muted small">Aucun signalement en attente</div>
                        <?php else: ?>
                        <?php foreach ($signalements as $s): ?>
                        <div class="d-flex align-items-start gap-2 p-3 border-bottom">
                            <i class="fas fa-flag text-danger mt-1 flex-shrink-0"></i>
                            <div>
                                <a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $s['info_slug'] ?>" class="small fw-semibold text-truncate d-block" style="max-width:200px" target="_blank">
                                    <?= htmlspecialchars(truncate($s['info_titre'], 45)) ?>
                                </a>
                                <small class="text-muted"><?= ucfirst(str_replace('_', ' ', $s['raison'])) ?> • <?= timeAgo($s['date_signalement']) ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-bolt me-2 text-warning"></i>Actions rapides</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="informations.php?statut=en_attente" class="btn btn-warning btn-sm">
                                <i class="fas fa-clock me-1"></i>Vérifier les infos en attente (<?= $stats['en_attente'] ?>)
                            </a>
                            <a href="commentaires.php" class="btn btn-info btn-sm text-white">
                                <i class="fas fa-comments me-1"></i>Modérer commentaires (<?= $commentairesEnAttente ?>)
                            </a>
                            <a href="utilisateurs.php" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-users me-1"></i>Gérer les utilisateurs
                            </a>
                            <?php if (isAdmin()): ?>
                            <a href="parametres.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-cogs me-1"></i>Paramètres du site
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const SITE_URL = '<?= SITE_URL ?>';
// Mini style pour btn-xs
document.head.insertAdjacentHTML('beforeend','<style>.btn-xs{padding:0.2rem 0.5rem;font-size:0.75rem}</style>');
</script>
</body>
</html>
