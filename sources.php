<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Sources fiables";
$db = Database::getInstance();
$sources = $db->fetchAll("SELECT * FROM sources_fiables WHERE actif = 1 ORDER BY fiabilite DESC, type, nom");
include __DIR__ . '/../includes/header.php';
?>
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Accueil</a></li><li class="breadcrumb-item active">Sources fiables</li></ol></nav>
        <h1 class="h3 mt-2 mb-1"><i class="fas fa-newspaper me-2 text-success"></i>Sources fiables pour la RDC</h1>
        <p class="text-muted">Médias, institutions et organisations de référence</p>
    </div>
</div>
<div class="container py-5">
    <div class="row g-4">
    <?php foreach ($sources as $s): ?>
    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 text-center p-3">
            <div class="mb-2" style="font-size:2rem">
                <?php $icons = ['media'=>'📰','gouvernement'=>'🏛️','ong'=>'🌍','institution'=>'🏥','autre'=>'🔗']; echo $icons[$s['type']]??'📄'; ?>
            </div>
            <h6 class="fw-bold"><?= htmlspecialchars($s['nom']) ?></h6>
            <p class="text-muted small flex-grow-1"><?= htmlspecialchars($s['description'] ?? '') ?></p>
            <div class="mb-2">
                <span class="badge bg-secondary"><?= ucfirst($s['type']) ?></span>
                <span class="badge bg-info"><?= $s['pays'] ?></span>
                <?php if ($s['fiabilite']): ?><span class="badge bg-success"><i class="fas fa-check me-1"></i>Fiable</span><?php endif; ?>
            </div>
            <a href="<?= htmlspecialchars($s['url']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-external-link-alt me-1"></i>Visiter
            </a>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
