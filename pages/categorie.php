<?php
require_once __DIR__ . '/../includes/functions.php';
$slugCat = sanitize($_GET['slug'] ?? '');
$db = Database::getInstance();
$cat = $db->fetchOne("SELECT * FROM categories WHERE slug = :slug AND actif = 1", ['slug' => $slugCat]);
if (!$cat) { header('Location: ' . SITE_URL . '/pages/informations.php'); exit; }

$pageTitle = $cat['nom'];
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$total = $db->count("SELECT COUNT(*) FROM informations WHERE categorie_id = :id", ['id' => $cat['id']]);
$offset = ($page-1)*$perPage;
$infos = $db->fetchAll("
    SELECT i.* FROM informations i
    WHERE i.categorie_id = :id
    ORDER BY i.date_soumission DESC LIMIT $perPage OFFSET $offset
", ['id' => $cat['id']]);
$totalPages = ceil($total / $perPage);

include __DIR__ . '/../includes/header.php';
?>
<div class="py-4" style="background:<?= $cat['couleur'] ?>22;border-bottom:3px solid <?= $cat['couleur'] ?>">
    <div class="container">
        <div class="d-flex align-items-center gap-3">
            <div style="width:60px;height:60px;background:<?=$cat['couleur']?>;border-radius:15px;display:flex;align-items:center;justify-content:center">
                <i class="<?=$cat['icone']?> text-white fa-lg"></i>
            </div>
            <div>
                <h1 class="h3 mb-1 fw-bold"><?= htmlspecialchars($cat['nom']) ?></h1>
                <p class="text-muted mb-0"><?= htmlspecialchars($cat['description'] ?? '') ?> — <?= number_format($total) ?> information(s)</p>
            </div>
        </div>
    </div>
</div>
<div class="container py-4">
    <?php if (empty($infos)): ?>
    <div class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i><h4 class="text-muted">Aucune information dans cette catégorie</h4></div>
    <?php else: ?>
    <div class="row g-3">
    <?php foreach ($infos as $info): $s = getStatutInfo($info['statut_verification']); ?>
    <div class="col-md-4 col-lg-3">
        <div class="info-card">
            <div class="status-strip" style="background:<?=$s['bg']?>"></div>
            <div class="card-body">
                <div class="mb-2"><?= renderStatutBadge($info['statut_verification']) ?></div>
                <h6 class="card-title"><a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>"><?= htmlspecialchars(truncate($info['titre'],80)) ?></a></h6>
                <div class="card-meta"><span><i class="fas fa-eye me-1"></i><?= $info['vues'] ?></span><span><?= timeAgo($info['date_soumission']) ?></span></div>
            </div>
            <div class="card-footer-custom">
                <small class="text-muted"><?= $info['reseau_social'] ?></small>
                <a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>" class="btn btn-sm btn-primary">Voir</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
    <?php if ($totalPages > 1): ?>
    <nav class="mt-4"><ul class="pagination justify-content-center">
        <?php for ($p=1;$p<=$totalPages;$p++): ?>
        <li class="page-item <?=$p===$page?'active':''?>"><a class="page-link" href="?slug=<?=$cat['slug']?>&page=<?=$p?>"><?=$p?></a></li>
        <?php endfor; ?>
    </ul></nav>
    <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
