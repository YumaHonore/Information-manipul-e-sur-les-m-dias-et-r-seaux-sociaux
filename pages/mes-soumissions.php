<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
$auth = new Auth(); $auth->requireLogin();
$pageTitle = "Mes soumissions";
$db = Database::getInstance();

$soumissions = $db->fetchAll("
    SELECT i.*, c.nom as cat_nom, c.couleur as cat_couleur
    FROM informations i
    LEFT JOIN categories c ON i.categorie_id = c.id
    WHERE i.auteur_soumission = :id
    ORDER BY i.date_soumission DESC
", ['id' => $_SESSION['user_id']]);

include __DIR__ . '/../includes/header.php';
?>
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h1 class="h3 mt-2"><i class="fas fa-file-alt me-2 text-primary"></i>Mes soumissions</h1>
        <p class="text-muted"><?= count($soumissions) ?> soumission(s)</p>
    </div>
</div>
<div class="container py-4">
    <?php if (empty($soumissions)): ?>
    <div class="text-center py-5">
        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
        <h4 class="text-muted">Aucune soumission</h4>
        <a href="<?= SITE_URL ?>/pages/soumettre.php" class="btn btn-primary mt-2">Soumettre une information</a>
    </div>
    <?php else: ?>
    <div class="row g-3">
    <?php foreach ($soumissions as $info): $s = getStatutInfo($info['statut_verification']); ?>
    <div class="col-md-6 col-lg-4">
        <div class="info-card">
            <div class="status-strip" style="background:<?=$s['bg']?>"></div>
            <div class="card-body">
                <div class="d-flex gap-2 mb-2"><?= renderStatutBadge($info['statut_verification']) ?></div>
                <h6 class="card-title"><a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>"><?= htmlspecialchars(truncate($info['titre'], 80)) ?></a></h6>
                <?php if ($info['explication_verification']): ?>
                <p class="small text-muted border-start border-success ps-2"><?= htmlspecialchars(truncate($info['explication_verification'], 80)) ?></p>
                <?php endif; ?>
                <div class="card-meta">
                    <span><i class="fas fa-clock me-1"></i><?= timeAgo($info['date_soumission']) ?></span>
                    <span><i class="fas fa-eye me-1"></i><?= $info['vues'] ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
