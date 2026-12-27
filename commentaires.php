<?php
require_once __DIR__ . '/../includes/auth.php';
$auth = new Auth(); $auth->requireVerificateur();
$pageTitle = "Commentaires";
$db = Database::getInstance();

// Traitement modération
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $cid    = (int)($_POST['comment_id'] ?? 0);
    if ($cid && in_array($action, ['approuver','rejeter','supprimer'])) {
        if ($action === 'supprimer') $db->delete('commentaires','id=:id',['id'=>$cid]);
        elseif ($action === 'approuver') $db->query("UPDATE commentaires SET statut='approuve' WHERE id=:id",['id'=>$cid]);
        else $db->query("UPDATE commentaires SET statut='rejete' WHERE id=:id",['id'=>$cid]);
    }
    header('Location: commentaires.php');
    exit;
}

$statut = $_GET['statut'] ?? 'en_attente';
$page   = max(1,(int)($_GET['page']??1));
$perPage = 20;
$total  = $db->count("SELECT COUNT(*) FROM commentaires WHERE statut=:s",['s'=>$statut]);
$offset = ($page-1)*$perPage;

$comments = $db->fetchAll("
    SELECT c.*, i.titre as info_titre, i.slug as info_slug,
           u.nom as user_nom, u.prenom as user_prenom
    FROM commentaires c
    JOIN informations i ON c.information_id = i.id
    LEFT JOIN utilisateurs u ON c.utilisateur_id = u.id
    WHERE c.statut = :s
    ORDER BY c.date_creation DESC
    LIMIT $perPage OFFSET $offset
",['s'=>$statut]);
?>
<!DOCTYPE html><html lang="fr"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=$pageTitle?> | Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/public/css/style.css">
</head><body>
<?php include __DIR__ . '/includes/sidebar.php'; ?>
<div class="admin-content">
<?php include __DIR__ . '/includes/topbar.php'; ?>
<div class="p-4">
    <h4 class="fw-bold mb-4"><i class="fas fa-comments me-2 text-info"></i>Modération des commentaires</h4>
    
    <!-- Onglets -->
    <ul class="nav nav-tabs mb-4">
        <?php foreach(['en_attente'=>'En attente','approuve'=>'Approuvés','rejete'=>'Rejetés'] as $k=>$v): ?>
        <?php $cnt = $db->count("SELECT COUNT(*) FROM commentaires WHERE statut=:s",['s'=>$k]); ?>
        <li class="nav-item">
            <a class="nav-link <?= $statut===$k?'active':'' ?>" href="?statut=<?=$k?>">
                <?=$v?> <span class="badge bg-secondary ms-1"><?=$cnt?></span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>

    <?php if (empty($comments)): ?>
    <div class="text-center py-5 text-muted"><i class="fas fa-comment-slash fa-3x mb-3 d-block"></i>Aucun commentaire</div>
    <?php else: ?>
    <div class="row g-3">
    <?php foreach ($comments as $c): ?>
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <strong><?= htmlspecialchars($c['user_prenom'] ? $c['user_prenom'].' '.$c['user_nom'] : ($c['nom_invite']??'Anonyme')) ?></strong>
                        <?php if ($c['email_invite']): ?><small class="text-muted ms-2"><?= htmlspecialchars($c['email_invite']) ?></small><?php endif; ?>
                        <small class="text-muted ms-2"><?= timeAgo($c['date_creation']) ?></small>
                    </div>
                    <form method="POST" class="d-flex gap-1">
                        <input type="hidden" name="comment_id" value="<?=$c['id']?>">
                        <?php if ($c['statut']==='en_attente'): ?>
                        <button name="action" value="approuver" class="btn btn-xs btn-success">Approuver</button>
                        <button name="action" value="rejeter"   class="btn btn-xs btn-warning">Rejeter</button>
                        <?php endif; ?>
                        <button name="action" value="supprimer" class="btn btn-xs btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                    </form>
                </div>
                <div class="bg-light p-2 rounded mb-2 small"><?= nl2br(htmlspecialchars($c['contenu'])) ?></div>
                <small class="text-muted">
                    <i class="fas fa-newspaper me-1"></i>Sur : 
                    <a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $c['info_slug'] ?>" target="_blank">
                        <?= htmlspecialchars(truncate($c['info_titre'], 60)) ?>
                    </a>
                </small>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>document.head.insertAdjacentHTML('beforeend','<style>.btn-xs{padding:0.2rem 0.5rem;font-size:0.75rem}</style>');</script>
</body></html>
