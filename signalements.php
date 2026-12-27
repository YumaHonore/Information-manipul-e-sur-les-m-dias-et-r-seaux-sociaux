<?php
require_once __DIR__ . '/../includes/auth.php';
$auth = new Auth(); $auth->requireVerificateur();
$pageTitle = "Signalements";
$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sid    = (int)($_POST['signal_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($sid && in_array($action, ['traiter','rejeter'])) {
        $newStatut = $action === 'traiter' ? 'traite' : 'rejete';
        $db->query("UPDATE signalements SET statut=:s WHERE id=:id",['s'=>$newStatut,'id'=>$sid]);
    }
    header('Location: signalements.php'); exit;
}

$statut = $_GET['statut'] ?? 'nouveau';
$signals = $db->fetchAll("
    SELECT s.*, i.titre as info_titre, i.slug as info_slug, u.nom as user_nom, u.prenom as user_prenom
    FROM signalements s
    JOIN informations i ON s.information_id = i.id
    LEFT JOIN utilisateurs u ON s.utilisateur_id = u.id
    WHERE s.statut = :s
    ORDER BY s.date_signalement DESC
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
    <h4 class="fw-bold mb-4"><i class="fas fa-flag me-2 text-danger"></i>Signalements</h4>
    <ul class="nav nav-tabs mb-4">
        <?php foreach(['nouveau'=>'Nouveaux','traite'=>'Traités','rejete'=>'Rejetés'] as $k=>$v): ?>
        <?php $cnt=$db->count("SELECT COUNT(*) FROM signalements WHERE statut=:s",['s'=>$k]); ?>
        <li class="nav-item"><a class="nav-link <?=$statut===$k?'active':''?>" href="?statut=<?=$k?>"><?=$v?> <span class="badge bg-secondary"><?=$cnt?></span></a></li>
        <?php endforeach; ?>
    </ul>
    <?php if (empty($signals)): ?>
    <div class="text-center py-5 text-muted"><i class="fas fa-flag-checkered fa-3x mb-3 d-block"></i>Aucun signalement</div>
    <?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark"><tr><th>Information</th><th>Raison</th><th>Description</th><th>Signalé par</th><th>Date</th><?php if($statut==='nouveau'):?><th>Actions</th><?php endif;?></tr></thead>
                <tbody>
                <?php foreach ($signals as $s): ?>
                <tr>
                    <td style="max-width:220px"><a href="<?=SITE_URL?>/pages/detail.php?slug=<?=$s['info_slug']?>" target="_blank" class="small text-truncate d-block fw-semibold"><?=htmlspecialchars(truncate($s['info_titre'],50))?></a></td>
                    <td><span class="badge bg-danger"><?=ucfirst(str_replace('_',' ',$s['raison']))?></span></td>
                    <td><small class="text-muted"><?=htmlspecialchars(truncate($s['description']??'',60))?></small></td>
                    <td><small><?=$s['user_prenom'] ? htmlspecialchars($s['user_prenom'].' '.$s['user_nom']) : 'Anonyme ('.htmlspecialchars($s['ip_address']).')'?></small></td>
                    <td><small class="text-muted"><?=timeAgo($s['date_signalement'])?></small></td>
                    <?php if ($statut==='nouveau'): ?>
                    <td>
                        <form method="POST" class="d-flex gap-1">
                            <input type="hidden" name="signal_id" value="<?=$s['id']?>">
                            <button name="action" value="traiter" class="btn btn-xs btn-success">Traiter</button>
                            <button name="action" value="rejeter"  class="btn btn-xs btn-secondary">Rejeter</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>document.head.insertAdjacentHTML('beforeend','<style>.btn-xs{padding:0.2rem 0.5rem;font-size:0.75rem}</style>');</script>
</body></html>
