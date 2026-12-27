<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Fact-Checks";
$db = Database::getInstance();

// Paramètres de filtrage
$statut    = $_GET['statut']    ?? '';
$categorie = $_GET['categorie'] ?? '';
$reseau    = $_GET['reseau']    ?? '';
$gravite   = $_GET['gravite']   ?? '';
$province  = $_GET['province']  ?? '';
$page      = max(1, (int)($_GET['page'] ?? 1));
$perPage   = 12;

// Construction de la requête
$where  = ["1=1"];
$params = [];

if ($statut)    { $where[] = "i.statut_verification = :statut";   $params['statut']    = $statut; }
if ($categorie) { $where[] = "c.slug = :categorie";               $params['categorie'] = $categorie; }
if ($reseau)    { $where[] = "i.reseau_social = :reseau";         $params['reseau']    = $reseau; }
if ($gravite)   { $where[] = "i.niveau_gravite = :gravite";       $params['gravite']   = $gravite; }
if ($province)  { $where[] = "i.province_rdc = :province";        $params['province']  = $province; }

$whereClause = implode(' AND ', $where);

// Total
$total = $db->count("SELECT COUNT(*) FROM informations i LEFT JOIN categories c ON i.categorie_id = c.id WHERE $whereClause", $params);
$totalPages = ceil($total / $perPage);
$offset = ($page - 1) * $perPage;

// Informations
$informations = $db->fetchAll("
    SELECT i.*, c.nom as categorie_nom, c.couleur as categorie_couleur, c.icone as categorie_icone
    FROM informations i
    LEFT JOIN categories c ON i.categorie_id = c.id
    WHERE $whereClause
    ORDER BY i.date_soumission DESC
    LIMIT $perPage OFFSET $offset
", $params);

// Categories pour filtre
$categories = $db->fetchAll("SELECT * FROM categories WHERE actif = 1 ORDER BY ordre");

// Provinces RDC
$provinces = ['Kinshasa','Kongo-Central','Kwango','Kwilu','Mai-Ndombe','Kasaï','Kasaï-Central','Kasaï-Oriental','Lomami','Sankuru','Maniema','Sud-Kivu','Nord-Kivu','Ituri','Haut-Uélé','Bas-Uélé','Nord-Ubangi','Sud-Ubangi','Équateur','Mongala','Tshuapa','Tshopo','Haut-Lomami','Tanganyika','Haut-Katanga','Lualaba'];

include __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>"><i class="fas fa-home"></i> Accueil</a></li>
                <li class="breadcrumb-item active">Fact-Checks</li>
            </ol>
        </nav>
        <h1 class="h3 mt-2 mb-1">Toutes les vérifications</h1>
        <p class="text-muted mb-0"><?= number_format($total) ?> information<?= $total > 1 ? 's' : '' ?> analysée<?= $total > 1 ? 's' : '' ?></p>
    </div>
</div>

<div class="container py-4">
    <!-- Filtres -->
    <div class="filters-bar mb-4">
        <form method="GET" id="filterForm">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Statut</label>
                    <select name="statut" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Tous</option>
                        <option value="vrai" <?= $statut==='vrai'?'selected':'' ?>>✅ Vrai</option>
                        <option value="faux" <?= $statut==='faux'?'selected':'' ?>>❌ Faux</option>
                        <option value="trompeur" <?= $statut==='trompeur'?'selected':'' ?>>⚠️ Trompeur</option>
                        <option value="partiellement_vrai" <?= $statut==='partiellement_vrai'?'selected':'' ?>>🔵 Part. vrai</option>
                        <option value="en_attente" <?= $statut==='en_attente'?'selected':'' ?>>⏳ En attente</option>
                        <option value="satire" <?= $statut==='satire'?'selected':'' ?>>🎭 Satire</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Catégorie</label>
                    <select name="categorie" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Toutes</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['slug'] ?>" <?= $categorie===$cat['slug']?'selected':'' ?>>
                            <?= htmlspecialchars($cat['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Réseau social</label>
                    <select name="reseau" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Tous</option>
                        <?php foreach (['Facebook','Twitter','WhatsApp','TikTok','YouTube','Instagram','Autre'] as $r): ?>
                        <option value="<?= $r ?>" <?= $reseau===$r?'selected':'' ?>><?= $r ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Gravité</label>
                    <select name="gravite" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Toutes</option>
                        <option value="critique" <?= $gravite==='critique'?'selected':'' ?>>🔴 Critique</option>
                        <option value="eleve"    <?= $gravite==='eleve'   ?'selected':'' ?>>🟠 Élevée</option>
                        <option value="moyen"    <?= $gravite==='moyen'   ?'selected':'' ?>>🟡 Moyenne</option>
                        <option value="faible"   <?= $gravite==='faible'  ?'selected':'' ?>>🟢 Faible</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Province</label>
                    <select name="province" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Toutes</option>
                        <?php foreach ($provinces as $p): ?>
                        <option value="<?= $p ?>" <?= $province===$p?'selected':'' ?>><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <?php if ($statut || $categorie || $reseau || $gravite || $province): ?>
                    <a href="<?= SITE_URL ?>/pages/informations.php" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-times me-1"></i>Effacer filtres
                    </a>
                    <?php else: ?>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-filter me-1"></i>Filtrer
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Résultats -->
    <?php if (empty($informations)): ?>
    <div class="text-center py-5">
        <i class="fas fa-search fa-3x text-muted mb-3"></i>
        <h4 class="text-muted">Aucun résultat</h4>
        <p class="text-muted">Aucune information ne correspond à vos critères de recherche.</p>
        <a href="<?= SITE_URL ?>/pages/informations.php" class="btn btn-primary">Voir toutes les informations</a>
    </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($informations as $info):
            $statutInfo = getStatutInfo($info['statut_verification']);
            $graviteInfo = getGraviteInfo($info['niveau_gravite']);
        ?>
        <div class="col-lg-4 col-md-6">
            <div class="info-card">
                <div class="status-strip" style="background:<?= $statutInfo['bg'] ?>"></div>
                <div class="card-img-wrapper" style="height:165px">
                    <?php if ($info['image_url'] || $info['image_locale']): ?>
                        <img src="<?= $info['image_locale'] ? UPLOAD_URL . $info['image_locale'] : htmlspecialchars($info['image_url']) ?>"
                             alt="<?= htmlspecialchars($info['titre']) ?>" loading="lazy">
                    <?php else: ?>
                        <div class="card-img-placeholder">
                            <i class="<?= $info['categorie_icone'] ?? 'fas fa-newspaper' ?>"></i>
                        </div>
                    <?php endif; ?>
                    <!-- Niveau gravité -->
                    <div style="position:absolute;top:8px;right:8px">
                        <span class="badge bg-<?= $graviteInfo['class'] === 'orange' ? 'warning' : $graviteInfo['class'] ?> text-dark">
                            <?= $graviteInfo['label'] ?>
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <?= renderStatutBadge($info['statut_verification']) ?>
                        <?php if ($info['categorie_nom']): ?>
                        <span class="card-category" style="color:<?= $info['categorie_couleur'] ?>">
                            <i class="<?= $info['categorie_icone'] ?>"></i> <?= htmlspecialchars($info['categorie_nom']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <h6 class="card-title">
                        <a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>">
                            <?= htmlspecialchars(truncate($info['titre'], 90)) ?>
                        </a>
                    </h6>
                    <div class="card-meta">
                        <span><i class="fas fa-eye me-1"></i><?= number_format($info['vues']) ?></span>
                        <span><i class="fab fa-whatsapp me-1"></i><?= $info['reseau_social'] ?></span>
                        <?php if ($info['province_rdc']): ?>
                        <span><i class="fas fa-map-marker-alt me-1"></i><?= $info['province_rdc'] ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer-custom">
                    <small class="text-muted"><?= timeAgo($info['date_soumission']) ?></small>
                    <a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>" class="btn btn-sm btn-primary">
                        Lire <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <nav class="mt-4" aria-label="Pagination">
        <ul class="pagination justify-content-center flex-wrap">
            <?php if ($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page-1])) ?>">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
            <?php endif; ?>
            <?php for ($p = max(1,$page-2); $p <= min($totalPages,$page+2); $p++): ?>
            <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
            </li>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
            <li class="page-item">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page+1])) ?>">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
            <?php endif; ?>
        </ul>
        <p class="text-center text-muted small">Page <?= $page ?> sur <?= $totalPages ?> (<?= number_format($total) ?> résultats)</p>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
