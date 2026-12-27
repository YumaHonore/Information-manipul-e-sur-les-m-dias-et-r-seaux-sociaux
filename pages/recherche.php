<?php
require_once __DIR__ . '/../includes/functions.php';
$q = sanitize($_GET['q'] ?? '');
$pageTitle = $q ? "Recherche : $q" : "Recherche";
$db = Database::getInstance();

$results = [];
$total   = 0;

if (strlen($q) >= 2) {
    $total = $db->count("SELECT COUNT(*) FROM informations WHERE titre LIKE :q OR contenu LIKE :q", ['q'=>"%$q%"]);
    $results = $db->fetchAll("
        SELECT i.*, c.nom as cat_nom, c.couleur as cat_couleur, c.icone as cat_icone
        FROM informations i
        LEFT JOIN categories c ON i.categorie_id = c.id
        WHERE i.titre LIKE :q OR i.contenu LIKE :q
        ORDER BY i.vues DESC LIMIT 24
    ", ['q'=>"%$q%"]);
}

include __DIR__ . '/../includes/header.php';
?>
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h1 class="h3 mt-1 mb-2"><i class="fas fa-search me-2 text-primary"></i>Résultats de recherche</h1>
        <form action="" method="GET" class="d-flex gap-2">
            <input type="text" name="q" class="form-control" value="<?= htmlspecialchars($q) ?>" placeholder="Rechercher..." style="max-width:500px">
            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
</div>
<div class="container py-4">
    <?php if ($q && strlen($q) >= 2): ?>
    <p class="text-muted mb-4"><strong><?= number_format($total) ?></strong> résultat<?= $total > 1 ? 's' : '' ?> pour "<strong><?= htmlspecialchars($q) ?></strong>"</p>
    <?php if (empty($results)): ?>
    <div class="text-center py-5"><i class="fas fa-search fa-3x text-muted mb-3 d-block"></i><h4 class="text-muted">Aucun résultat</h4><p class="text-muted">Essayez d'autres mots-clés</p></div>
    <?php else: ?>
    <div class="row g-3">
    <?php foreach ($results as $info): $s = getStatutInfo($info['statut_verification']); ?>
    <div class="col-md-6 col-lg-4">
        <div class="info-card">
            <div class="status-strip" style="background:<?= $s['bg'] ?>"></div>
            <div class="card-body">
                <div class="d-flex gap-2 mb-2"><?= renderStatutBadge($info['statut_verification']) ?></div>
                <h6 class="card-title"><a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>"><?= htmlspecialchars(truncate($info['titre'],80)) ?></a></h6>
                <p class="text-muted small"><?= truncate($info['contenu'], 100) ?></p>
                <div class="card-meta"><span><i class="fas fa-eye me-1"></i><?= $info['vues'] ?></span><span><?= timeAgo($info['date_soumission']) ?></span></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php else: ?>
    <div class="text-center py-5"><i class="fas fa-search fa-3x text-muted mb-3 d-block"></i><h4>Rechercher une information</h4><p class="text-muted">Entrez un mot-clé pour rechercher dans notre base de données</p></div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
