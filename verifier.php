<?php
require_once __DIR__ . '/../includes/auth.php';
$auth = new Auth();
$auth->requireVerificateur();

$pageTitle = "Vérifier une information";
$db = Database::getInstance();

// Si ID fourni, charger l'info
$id = (int)($_GET['id'] ?? 0);
$info = null;
if ($id) {
    $info = $db->fetchOne("
        SELECT i.*, c.nom as cat_nom, c.slug as cat_slug,
               u.nom as auteur_nom, u.prenom as auteur_prenom
        FROM informations i
        LEFT JOIN categories c ON i.categorie_id = c.id
        LEFT JOIN utilisateurs u ON i.auteur_soumission = u.id
        WHERE i.id = :id
    ", ['id' => $id]);
}

// Si pas d'info, prendre la prochaine en attente
if (!$info) {
    $info = $db->fetchOne("
        SELECT i.*, c.nom as cat_nom
        FROM informations i
        LEFT JOIN categories c ON i.categorie_id = c.id
        WHERE i.statut_verification = 'en_attente'
        ORDER BY i.date_soumission ASC LIMIT 1
    ");
}

$categories = $db->fetchAll("SELECT * FROM categories WHERE actif=1 ORDER BY ordre");

// Traitement du formulaire de vérification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verifier') {
    $infoId   = (int)$_POST['information_id'];
    $statut   = sanitize($_POST['statut_verification']);
    $gravite  = sanitize($_POST['niveau_gravite']);
    $explication = sanitize($_POST['explication_verification']);
    $sources  = sanitize($_POST['sources_verification']);
    $catId    = (int)$_POST['categorie_id'];
    
    $validStatuts = ['vrai','faux','trompeur','partiellement_vrai','non_verifie','satire'];
    if (!in_array($statut, $validStatuts)) {
        $error = 'Statut invalide';
    } else {
        $db->query("
            UPDATE informations SET 
                statut_verification = :statut,
                niveau_gravite = :gravite,
                explication_verification = :explication,
                sources_verification = :sources,
                verificateur_id = :verif,
                date_verification = NOW(),
                categorie_id = :cat
            WHERE id = :id
        ", [
            'statut'      => $statut,
            'gravite'     => $gravite,
            'explication' => $explication,
            'sources'     => $sources,
            'verif'       => $_SESSION['user_id'],
            'cat'         => $catId ?: null,
            'id'          => $infoId,
        ]);
        
        header('Location: verifier.php?verified=1');
        exit;
    }
}

$verified = isset($_GET['verified']);
?>
<!DOCTYPE html><html lang="fr"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $pageTitle ?> | Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/public/css/style.css">
</head><body>
<?php include __DIR__ . '/includes/sidebar.php'; ?>
<div class="admin-content">
<?php include __DIR__ . '/includes/topbar.php'; ?>
<div class="p-4">
    <?php if ($verified): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>Vérification enregistrée avec succès !
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <h4 class="fw-bold mb-4"><i class="fas fa-check-double me-2 text-primary"></i><?= $pageTitle ?></h4>

    <?php if (!$info): ?>
    <div class="text-center py-5">
        <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
        <h4 class="text-success">Tout est vérifié !</h4>
        <p class="text-muted">Il n'y a aucune information en attente de vérification.</p>
        <a href="informations.php" class="btn btn-primary">Voir toutes les informations</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <!-- Info à vérifier -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-warning bg-opacity-10 border-warning">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-newspaper me-2"></i>Information à vérifier</h6>
                        <a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-external-link-alt me-1"></i>Voir public
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-warning text-dark me-2">
                            <i class="fas fa-clock me-1"></i>
                            <?= $info['statut_verification'] === 'en_attente' ? 'En attente' : getStatutInfo($info['statut_verification'])['label'] ?>
                        </span>
                        <span class="badge bg-secondary"><?= $info['reseau_social'] ?></span>
                        <?php if ($info['province_rdc']): ?>
                        <span class="badge bg-info"><?= htmlspecialchars($info['province_rdc']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <h5 class="fw-bold mb-3"><?= htmlspecialchars($info['titre']) ?></h5>
                    
                    <div class="bg-light p-3 rounded border-start border-3 border-warning mb-3">
                        <strong class="d-block mb-2 small text-muted"><i class="fas fa-quote-left me-1"></i>INFORMATION SIGNALÉE :</strong>
                        <?= nl2br(htmlspecialchars($info['contenu'])) ?>
                    </div>
                    
                    <?php if ($info['url_source']): ?>
                    <div class="mb-2">
                        <strong class="small"><i class="fas fa-link me-1 text-primary"></i>Source :</strong>
                        <a href="<?= htmlspecialchars($info['url_source']) ?>" target="_blank" class="small ms-1"><?= htmlspecialchars(truncate($info['url_source'], 80)) ?></a>
                    </div>
                    <?php endif; ?>
                    
                    <div class="mt-3 text-muted small d-flex gap-3">
                        <span><i class="fas fa-calendar me-1"></i>Soumis le <?= formatDate($info['date_soumission'], 'd/m/Y H:i') ?></span>
                        <?php if ($info['auteur_nom']): ?>
                        <span><i class="fas fa-user me-1"></i>Par <?= htmlspecialchars($info['auteur_prenom'].' '.$info['auteur_nom']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Autres infos en attente -->
            <?php
            $enAttente = $db->fetchAll("SELECT id, titre, reseau_social FROM informations WHERE statut_verification='en_attente' AND id != :id ORDER BY date_soumission ASC LIMIT 5", ['id'=>$info['id']]);
            ?>
            <?php if (!empty($enAttente)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-semibold"><i class="fas fa-list me-2 text-warning"></i>Autres en attente (<?= count($enAttente) ?>)</h6>
                </div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($enAttente as $ea): ?>
                    <li class="list-group-item py-2">
                        <a href="verifier.php?id=<?= $ea['id'] ?>" class="text-truncate d-block small fw-semibold" style="max-width:400px">
                            <?= htmlspecialchars(truncate($ea['titre'], 70)) ?>
                        </a>
                        <small class="text-muted"><?= $ea['reseau_social'] ?></small>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>

        <!-- Formulaire de vérification -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm sticky-top" style="top:80px">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-gavel me-2"></i>Formulaire de vérification</h6>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="verifier">
                        <input type="hidden" name="information_id" value="<?= $info['id'] ?>">

                        <!-- Verdict -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Verdict *</label>
                            <div class="row g-2">
                                <?php
                                $verdicts = [
                                    ['value'=>'vrai',             'label'=>'Vrai',           'color'=>'success', 'icon'=>'fas fa-check-circle'],
                                    ['value'=>'faux',             'label'=>'Faux',           'color'=>'danger',  'icon'=>'fas fa-times-circle'],
                                    ['value'=>'trompeur',         'label'=>'Trompeur',       'color'=>'warning', 'icon'=>'fas fa-exclamation-circle'],
                                    ['value'=>'partiellement_vrai','label'=>'Part. vrai',    'color'=>'info',    'icon'=>'fas fa-adjust'],
                                    ['value'=>'non_verifie',      'label'=>'Non vérifié',    'color'=>'secondary','icon'=>'fas fa-question-circle'],
                                    ['value'=>'satire',           'label'=>'Satire',         'color'=>'purple',  'icon'=>'fas fa-theater-masks'],
                                ];
                                foreach ($verdicts as $v):
                                ?>
                                <div class="col-6">
                                    <div class="form-check p-0">
                                        <input class="d-none" type="radio" name="statut_verification" 
                                               id="v_<?= $v['value'] ?>" value="<?= $v['value'] ?>"
                                               <?= $info['statut_verification']===$v['value']?'checked':'' ?> required>
                                        <label for="v_<?= $v['value'] ?>" class="btn btn-outline-<?= $v['color']==='orange'?'warning':$v['color'] ?> btn-sm w-100 verdict-label">
                                            <i class="<?= $v['icon'] ?> me-1"></i><?= $v['label'] ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Niveau de gravité -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Niveau de gravité</label>
                            <select name="niveau_gravite" class="form-select form-select-sm">
                                <option value="faible"   <?= $info['niveau_gravite']==='faible'?'selected':'' ?>>🟢 Faible</option>
                                <option value="moyen"    <?= $info['niveau_gravite']==='moyen'?'selected':'' ?>>🟡 Moyen</option>
                                <option value="eleve"    <?= $info['niveau_gravite']==='eleve'?'selected':'' ?>>🟠 Élevé</option>
                                <option value="critique" <?= $info['niveau_gravite']==='critique'?'selected':'' ?>>🔴 Critique</option>
                            </select>
                        </div>

                        <!-- Catégorie -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catégorie</label>
                            <select name="categorie_id" class="form-select form-select-sm">
                                <option value="">-- Non catégorisé --</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $info['categorie_id']==$cat['id']?'selected':'' ?>>
                                    <?= htmlspecialchars($cat['nom']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Explication -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Explication du verdict *</label>
                            <textarea name="explication_verification" class="form-control form-control-sm" rows="4" 
                                      placeholder="Expliquez pourquoi cette information est vraie/fausse/trompeuse..." required><?= htmlspecialchars($info['explication_verification'] ?? '') ?></textarea>
                        </div>

                        <!-- Sources -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Sources de vérification</label>
                            <textarea name="sources_verification" class="form-control form-control-sm" rows="3"
                                      placeholder="Listez les sources utilisées pour vérifier..."><?= htmlspecialchars($info['sources_verification'] ?? '') ?></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold">
                                <i class="fas fa-save me-1"></i>Enregistrer le verdict
                            </button>
                            <a href="informations.php?statut=en_attente" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-right me-1"></i>Passer à la suivante
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Gérer le style des boutons radio verdict
document.querySelectorAll('input[name="statut_verification"]').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.verdict-label').forEach(l => l.classList.remove('active'));
        if (radio.checked) radio.nextElementSibling.classList.add('active');
    });
    if (radio.checked) radio.nextElementSibling.classList.add('active');
});
</script>
</body></html>
