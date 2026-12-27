<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
$auth = new Auth(); $auth->requireLogin();
$pageTitle = "Mon profil";
$db = Database::getInstance();

$user = getCurrentUser();
$success = false; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['nom'=>sanitize($_POST['nom']??''),'prenom'=>sanitize($_POST['prenom']??''),'telephone'=>sanitize($_POST['telephone']??''),'ville'=>sanitize($_POST['ville']??''),'province'=>sanitize($_POST['province']??''),'bio'=>sanitize($_POST['bio']??'')];
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error']===UPLOAD_ERR_OK) {
        $up = uploadImage($_FILES['avatar'],'avatars');
        if ($up['success']) $data['avatar'] = $up['filename'];
    }
    $db->update('utilisateurs', $data, 'id = :id', ['id'=>$user['id']]);
    if (!empty($_POST['new_password']) && strlen($_POST['new_password'])>=8 && $_POST['new_password']===($_POST['confirm_password']??'')) {
        $db->query("UPDATE utilisateurs SET mot_de_passe=:p WHERE id=:id",['p'=>password_hash($_POST['new_password'],PASSWORD_BCRYPT,['cost'=>12]),'id'=>$user['id']]);
    }
    $success = true;
    $user = getCurrentUser();
}

$soumissions = $db->fetchAll("SELECT titre, slug, statut_verification, date_soumission FROM informations WHERE auteur_soumission=:id ORDER BY date_soumission DESC LIMIT 10",['id'=>$user['id']]);
$provinces = ['Kinshasa','Kongo-Central','Kwango','Kwilu','Mai-Ndombe','Kasaï','Kasaï-Central','Kasaï-Oriental','Lomami','Sankuru','Maniema','Sud-Kivu','Nord-Kivu','Ituri','Haut-Uélé','Bas-Uélé','Nord-Ubangi','Sud-Ubangi','Équateur','Mongala','Tshuapa','Tshopo','Haut-Lomami','Tanganyika','Haut-Katanga','Lualaba'];

include __DIR__ . '/../includes/header.php';
?>
<div class="py-4 bg-white border-bottom"><div class="container"><h1 class="h3 mt-2"><i class="fas fa-user me-2 text-primary"></i>Mon profil</h1></div></div>
<div class="container py-5">
    <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check me-2"></i>Profil mis à jour !</div><?php endif; ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4">Modifier mes informations</h5>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">Prénom</label><input type="text" class="form-control" name="prenom" value="<?=htmlspecialchars($user['prenom'])?>"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Nom</label><input type="text" class="form-control" name="nom" value="<?=htmlspecialchars($user['nom'])?>"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Téléphone</label><input type="tel" class="form-control" name="telephone" value="<?=htmlspecialchars($user['telephone']??'')?>"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Ville</label><input type="text" class="form-control" name="ville" value="<?=htmlspecialchars($user['ville']??'')?>"></div>
                        <div class="col-12"><label class="form-label fw-semibold">Province</label>
                            <select class="form-select" name="province"><?php foreach($provinces as $p): ?><option <?=$user['province']===$p?'selected':''?>><?=$p?></option><?php endforeach; ?></select>
                        </div>
                        <div class="col-12"><label class="form-label fw-semibold">Bio</label><textarea class="form-control" name="bio" rows="3"><?=htmlspecialchars($user['bio']??'')?></textarea></div>
                        <div class="col-12"><label class="form-label fw-semibold">Photo de profil</label><input type="file" class="form-control" name="avatar" accept="image/*"></div>
                        <div class="col-12"><hr><h6 class="fw-bold">Changer le mot de passe</h6></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Nouveau MDP</label><input type="password" class="form-control" name="new_password" placeholder="Laisser vide pour ne pas changer" minlength="8"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Confirmer</label><input type="password" class="form-control" name="confirm_password"></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary fw-bold"><i class="fas fa-save me-1"></i>Enregistrer</button></div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sidebar-widget text-center">
                <div style="width:80px;height:80px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-size:2rem;font-weight:700;margin:0 auto 1rem">
                    <?php if ($user['avatar']): ?><img src="<?=UPLOAD_URL.$user['avatar']?>" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                    <?php else: ?><?=strtoupper(substr($user['prenom'],0,1))?><?php endif; ?>
                </div>
                <h5 class="fw-bold"><?=htmlspecialchars($user['prenom'].' '.$user['nom'])?></h5>
                <p class="text-muted small"><?=htmlspecialchars($user['email'])?></p>
                <span class="badge bg-primary mb-3"><?=ucfirst($user['role'])?></span>
                <?php if ($user['bio']): ?><p class="text-muted small"><?=htmlspecialchars($user['bio'])?></p><?php endif; ?>
            </div>
            <div class="sidebar-widget">
                <div class="widget-title"><i class="fas fa-file-alt"></i>Mes soumissions</div>
                <?php if (empty($soumissions)): ?><p class="text-muted small">Aucune soumission</p>
                <?php else: foreach ($soumissions as $s): $si=getStatutInfo($s['statut_verification']); ?>
                <div class="trending-item">
                    <span class="badge-statut badge-<?=$si['class']?>" style="width:20px;height:20px;display:flex;align-items:center;justify-content:center;border-radius:50%;flex-shrink:0"><i class="<?=$si['icon']?>" style="font-size:0.65rem"></i></span>
                    <a href="<?=SITE_URL?>/pages/detail.php?slug=<?=$s['slug']?>" class="trending-title"><?=htmlspecialchars(truncate($s['titre'],55))?></a>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
