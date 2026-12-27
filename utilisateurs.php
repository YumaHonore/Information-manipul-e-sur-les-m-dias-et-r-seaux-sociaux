<?php
require_once __DIR__ . '/../includes/auth.php';
$auth = new Auth(); $auth->requireAdmin();
$pageTitle = "Utilisateurs";
$db = Database::getInstance();

// Traitement actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid    = (int)($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($uid && $uid !== (int)$_SESSION['user_id']) {
        if ($action === 'activer')  $db->query("UPDATE utilisateurs SET statut='actif' WHERE id=:id", ['id'=>$uid]);
        if ($action === 'suspendre') $db->query("UPDATE utilisateurs SET statut='suspendu' WHERE id=:id", ['id'=>$uid]);
        if ($action === 'bannir')   $db->query("UPDATE utilisateurs SET statut='banni' WHERE id=:id", ['id'=>$uid]);
        if ($action === 'changer_role') {
            $newRole = in_array($_POST['new_role']??'',['utilisateur','verificateur','admin']) ? $_POST['new_role'] : 'utilisateur';
            $db->query("UPDATE utilisateurs SET role=:r WHERE id=:id",['r'=>$newRole,'id'=>$uid]);
        }
    }
    header('Location: utilisateurs.php');
    exit;
}

$search = sanitize($_GET['q'] ?? '');
$role   = $_GET['role'] ?? '';
$where  = ['1=1']; $params = [];
if ($search) { $where[]='(nom LIKE :q OR prenom LIKE :q OR email LIKE :q)'; $params['q']="%$search%"; }
if ($role)   { $where[]='role=:role'; $params['role']=$role; }
$wc = implode(' AND ',$where);

$users = $db->fetchAll("SELECT u.*, (SELECT COUNT(*) FROM informations WHERE auteur_soumission=u.id) as nb_soumissions FROM utilisateurs u WHERE $wc ORDER BY date_creation DESC", $params);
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
    <h4 class="fw-bold mb-4"><i class="fas fa-users me-2 text-primary"></i>Gestion des utilisateurs</h4>

    <!-- Filtre -->
    <form method="GET" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4"><input type="text" name="q" class="form-control form-control-sm" placeholder="Rechercher..." value="<?=htmlspecialchars($search)?>"></div>
            <div class="col-md-2">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Tous rôles</option>
                    <option value="utilisateur" <?=$role==='utilisateur'?'selected':''?>>Utilisateur</option>
                    <option value="verificateur" <?=$role==='verificateur'?'selected':''?>>Vérificateur</option>
                    <option value="admin" <?=$role==='admin'?'selected':''?>>Admin</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100"><i class="fas fa-search me-1"></i>Filtrer</button></div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr><th>Utilisateur</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Province</th><th>Soumissions</th><th>Créé le</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): 
                    $roleBadge = ['admin'=>'danger','verificateur'=>'primary','utilisateur'=>'secondary'][$u['role']]??'secondary';
                    $statuBadge = ['actif'=>'success','suspendu'=>'warning','banni'=>'danger'][$u['statut']]??'secondary';
                ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:50%;background:#2563a8;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;flex-shrink:0">
                                <?=strtoupper(substr($u['prenom'],0,1))?>
                            </div>
                            <div>
                                <div class="fw-semibold small"><?=htmlspecialchars($u['prenom'].' '.$u['nom'])?></div>
                                <?php if($u['ville']): ?><small class="text-muted"><?=htmlspecialchars($u['ville'])?></small><?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td><small><?=htmlspecialchars($u['email'])?></small></td>
                    <td><span class="badge bg-<?=$roleBadge?>"><?=ucfirst($u['role'])?></span></td>
                    <td><span class="badge bg-<?=$statuBadge?>"><?=ucfirst($u['statut'])?></span></td>
                    <td><small><?=htmlspecialchars($u['province']??'-')?></small></td>
                    <td class="text-center"><?=$u['nb_soumissions']?></td>
                    <td><small class="text-muted"><?=formatDate($u['date_creation'],'d/m/Y')?></small></td>
                    <td>
                        <?php if ($u['id'] !== (int)$_SESSION['user_id']): ?>
                        <div class="dropdown">
                            <button class="btn btn-xs btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Actions</button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text small fw-semibold text-muted">Statut</span></li>
                                <?php if ($u['statut']!=='actif'): ?>
                                <li>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?=$u['id']?>">
                                        <button name="action" value="activer" class="dropdown-item text-success"><i class="fas fa-check me-2"></i>Activer</button>
                                    </form>
                                </li>
                                <?php endif; ?>
                                <?php if ($u['statut']!=='suspendu'): ?>
                                <li>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?=$u['id']?>">
                                        <button name="action" value="suspendre" class="dropdown-item text-warning"><i class="fas fa-pause me-2"></i>Suspendre</button>
                                    </form>
                                </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><span class="dropdown-item-text small fw-semibold text-muted">Changer rôle</span></li>
                                <?php foreach(['utilisateur','verificateur','admin'] as $r): ?>
                                <?php if ($r !== $u['role']): ?>
                                <li>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?=$u['id']?>">
                                        <input type="hidden" name="new_role" value="<?=$r?>">
                                        <button name="action" value="changer_role" class="dropdown-item"><i class="fas fa-user-tag me-2"></i>→ <?=ucfirst($r)?></button>
                                    </form>
                                </li>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php else: ?>
                        <span class="badge bg-info">Vous</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>document.head.insertAdjacentHTML('beforeend','<style>.btn-xs{padding:0.2rem 0.5rem;font-size:0.75rem}</style>');</script>
</body></html>
