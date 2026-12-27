<?php
require_once __DIR__ . '/../includes/auth.php';
$auth = new Auth(); $auth->requireAdmin();
$pageTitle = "Paramètres";
$db = Database::getInstance();
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $val) {
        if ($key === 'csrf_token') continue;
        $db->query("UPDATE parametres SET valeur=:v WHERE cle=:k", ['v'=>sanitize($val),'k'=>$key]);
    }
    $success = true;
}
$params = [];
$allParams = $db->fetchAll("SELECT * FROM parametres ORDER BY id");
foreach ($allParams as $p) { $params[$p['cle']] = $p['valeur']; }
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
    <h4 class="fw-bold mb-4"><i class="fas fa-cogs me-2 text-secondary"></i>Paramètres du site</h4>
    
    <?php if ($success): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Paramètres sauvegardés avec succès !</div>
    <?php endif; ?>

    <form method="POST">
        <div class="row g-4">
            <!-- Infos générales -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>Informations générales</div>
                    <div class="card-body">
                        <?php $fields = ['site_nom'=>'Nom du site','site_slogan'=>'Slogan','site_email'=>'Email de contact','site_telephone'=>'Téléphone','site_adresse'=>'Adresse']; ?>
                        <?php foreach ($fields as $k=>$label): ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small"><?=$label?></label>
                            <input type="text" name="<?=$k?>" class="form-control form-control-sm" value="<?=htmlspecialchars($params[$k]??'')?>">
                        </div>
                        <?php endforeach; ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Méta description</label>
                            <textarea name="meta_description" class="form-control form-control-sm" rows="3"><?=htmlspecialchars($params['meta_description']??'')?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Réseaux & Fonctionnalités -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white fw-bold"><i class="fas fa-share-alt me-2 text-info"></i>Réseaux sociaux</div>
                    <div class="card-body">
                        <?php $social = ['facebook_url'=>'Facebook URL','twitter_url'=>'Twitter URL']; ?>
                        <?php foreach ($social as $k=>$label): ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small"><?=$label?></label>
                            <input type="url" name="<?=$k?>" class="form-control form-control-sm" value="<?=htmlspecialchars($params[$k]??'')?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold"><i class="fas fa-toggle-on me-2 text-success"></i>Fonctionnalités</div>
                    <div class="card-body">
                        <?php
                        $toggles = [
                            'moderation_commentaires' => 'Modération des commentaires',
                            'inscription_ouverte'     => 'Inscriptions ouvertes',
                            'maintenance'             => 'Mode maintenance',
                        ];
                        foreach ($toggles as $k=>$label):
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="form-label fw-semibold small mb-0"><?=$label?></label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="hidden" name="<?=$k?>" value="0">
                                <input class="form-check-input" type="checkbox" name="<?=$k?>" value="1" <?=($params[$k]??'0')==='1'?'checked':''?> style="font-size:1.2rem">
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <div class="mb-0">
                            <label class="form-label fw-semibold small">Articles par page</label>
                            <input type="number" name="articles_par_page" class="form-control form-control-sm" min="4" max="50" value="<?=$params['articles_par_page']??12?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary fw-bold px-5">
                <i class="fas fa-save me-2"></i>Sauvegarder les paramètres
            </button>
        </div>
    </form>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
