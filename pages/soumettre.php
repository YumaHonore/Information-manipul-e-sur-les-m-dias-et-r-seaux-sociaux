<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Soumettre une information";
$db = Database::getInstance();

$categories = $db->fetchAll("SELECT * FROM categories WHERE actif = 1 ORDER BY ordre");
$provinces = ['Kinshasa','Kongo-Central','Kwango','Kwilu','Mai-Ndombe','Kasaï','Kasaï-Central','Kasaï-Oriental','Lomami','Sankuru','Maniema','Sud-Kivu','Nord-Kivu','Ituri','Haut-Uélé','Bas-Uélé','Nord-Ubangi','Sud-Ubangi','Équateur','Mongala','Tshuapa','Tshopo','Haut-Lomami','Tanganyika','Haut-Katanga','Lualaba'];

include __DIR__ . '/../includes/header.php';
?>

<div class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Accueil</a></li>
                <li class="breadcrumb-item active">Soumettre une information</li>
            </ol>
        </nav>
        <h1 class="h3 mt-2 mb-1"><i class="fas fa-plus-circle me-2 text-danger"></i>Soumettre une information à vérifier</h1>
        <p class="text-muted mb-0">Signalez une information douteuse que vous avez vue sur les réseaux sociaux</p>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <!-- Alerte info -->
                    <div class="alert alert-info d-flex gap-2 mb-4">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>
                            <strong>Important :</strong> Assurez-vous de soumettre des informations réelles que vous avez vues circuler sur les réseaux sociaux. 
                            Notre équipe examinera chaque soumission dans les meilleurs délais.
                        </div>
                    </div>

                    <form id="soumettreForm" action="<?= SITE_URL ?>/api/soumettre.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                        <!-- Titre -->
                        <div class="mb-3">
                            <label for="titre" class="form-label fw-semibold">
                                <i class="fas fa-heading me-1 text-primary"></i>Titre / Affirmation principale *
                            </label>
                            <input type="text" class="form-control" id="titre" name="titre" required maxlength="500"
                                   placeholder="Ex: Le gouvernement a annoncé la gratuité totale de l'enseignement...">
                            <div class="form-text">
                                Slug automatique : <span id="slugDisplay" class="text-muted fst-italic">slug-automatique</span>
                            </div>
                        </div>

                        <!-- Contenu -->
                        <div class="mb-3">
                            <label for="contenu" class="form-label fw-semibold">
                                <i class="fas fa-align-left me-1 text-primary"></i>Description détaillée *
                            </label>
                            <textarea class="form-control" id="contenu" name="contenu" rows="5" required minlength="20"
                                      placeholder="Décrivez en détail l'information que vous souhaitez signaler. Où l'avez-vous vue ? Quel était le contexte ?"></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- URL source -->
                            <div class="col-md-6">
                                <label for="url_source" class="form-label fw-semibold">
                                    <i class="fas fa-link me-1 text-primary"></i>Lien source (URL)
                                </label>
                                <input type="url" class="form-control" id="url_source" name="url_source"
                                       placeholder="https://www.facebook.com/...">
                                <div class="form-text">Lien vers le post/article original</div>
                            </div>

                            <!-- Réseau social -->
                            <div class="col-md-6">
                                <label for="reseau_social" class="form-label fw-semibold">
                                    <i class="fas fa-share-alt me-1 text-primary"></i>Réseau social *
                                </label>
                                <select class="form-select" id="reseau_social" name="reseau_social" required>
                                    <option value="">-- Sélectionner --</option>
                                    <?php foreach (['Facebook','Twitter','WhatsApp','TikTok','YouTube','Instagram','Autre'] as $r): ?>
                                    <option value="<?= $r ?>"><?= $r ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- Catégorie -->
                            <div class="col-md-4">
                                <label for="categorie_id" class="form-label fw-semibold">
                                    <i class="fas fa-tag me-1 text-primary"></i>Catégorie
                                </label>
                                <select class="form-select" id="categorie_id" name="categorie_id">
                                    <option value="">-- Non catégorisé --</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Province -->
                            <div class="col-md-4">
                                <label for="province_rdc" class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt me-1 text-primary"></i>Province concernée
                                </label>
                                <select class="form-select" id="province_rdc" name="province_rdc">
                                    <option value="">-- Province --</option>
                                    <?php foreach ($provinces as $p): ?>
                                    <option value="<?= $p ?>"><?= $p ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Langue -->
                            <div class="col-md-4">
                                <label for="langue" class="form-label fw-semibold">
                                    <i class="fas fa-language me-1 text-primary"></i>Langue de l'info
                                </label>
                                <select class="form-select" id="langue" name="langue">
                                    <option value="fr">Français</option>
                                    <option value="lingala">Lingala</option>
                                    <option value="swahili">Swahili</option>
                                    <option value="kikongo">Kikongo</option>
                                    <option value="tshiluba">Tshiluba</option>
                                </select>
                            </div>
                        </div>

                        <!-- Image URL -->
                        <div class="mb-3">
                            <label for="image_url" class="form-label fw-semibold">
                                <i class="fas fa-image me-1 text-primary"></i>URL de l'image (optionnel)
                            </label>
                            <input type="url" class="form-control" id="image_url" name="image_url"
                                   placeholder="https://example.com/image.jpg">
                        </div>

                        <!-- Upload image -->
                        <div class="mb-3">
                            <label for="imageInput" class="form-label fw-semibold">
                                <i class="fas fa-upload me-1 text-primary"></i>Ou télécharger une capture d'écran
                            </label>
                            <input type="file" class="form-control" id="imageInput" name="image" accept="image/*">
                            <div class="form-text">Formats acceptés : JPG, PNG, GIF, WEBP — Max 5 MB</div>
                            <img id="imagePreview" class="mt-2 d-none img-thumbnail" style="max-height:200px">
                        </div>

                        <!-- Date publication originale -->
                        <div class="mb-4">
                            <label for="date_pub" class="form-label fw-semibold">
                                <i class="fas fa-calendar me-1 text-primary"></i>Date de publication originale (si connue)
                            </label>
                            <input type="date" class="form-control" id="date_pub" name="date_publication_originale"
                                   max="<?= date('Y-m-d') ?>">
                        </div>

                        <!-- Soumetteur info (si non connecté) -->
                        <?php if (!isLoggedIn()): ?>
                        <div class="border rounded p-3 mb-4 bg-light">
                            <h6 class="fw-semibold mb-3"><i class="fas fa-user me-2"></i>Vos informations (optionnel)</h6>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="text" class="form-control form-control-sm" name="soumetteur_nom" placeholder="Nom">
                                </div>
                                <div class="col-md-6">
                                    <input type="email" class="form-control form-control-sm" name="soumetteur_email" placeholder="Email">
                                </div>
                            </div>
                            <div class="form-text mt-1">Vos données ne seront pas publiées.</div>
                        </div>
                        <?php endif; ?>

                        <!-- Conditions -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="conditions" required>
                            <label class="form-check-label small" for="conditions">
                                Je confirme que cette information circule réellement sur les réseaux sociaux et que ma soumission est de bonne foi.
                                J'accepte les <a href="<?= SITE_URL ?>/pages/cgv.php" target="_blank">conditions d'utilisation</a>.
                            </label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger btn-lg px-5" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Soumettre pour vérification
                            </button>
                            <a href="<?= SITE_URL ?>/pages/informations.php" class="btn btn-outline-secondary btn-lg">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar infos -->
        <div class="col-lg-4">
            <div class="sidebar-widget">
                <div class="widget-title"><i class="fas fa-question-circle"></i> Comment ça marche ?</div>
                <div class="d-flex gap-2 mb-3">
                    <div style="width:28px;height:28px;border-radius:50%;background:#3498db;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;flex-shrink:0">1</div>
                    <div><strong>Soumettez</strong> l'information avec tous les détails disponibles</div>
                </div>
                <div class="d-flex gap-2 mb-3">
                    <div style="width:28px;height:28px;border-radius:50%;background:#9b59b6;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;flex-shrink:0">2</div>
                    <div><strong>Notre équipe</strong> analyse l'information (24-72h)</div>
                </div>
                <div class="d-flex gap-2 mb-3">
                    <div style="width:28px;height:28px;border-radius:50%;background:#27ae60;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;flex-shrink:0">3</div>
                    <div><strong>Un verdict</strong> est publié avec les sources vérifiées</div>
                </div>
            </div>

            <div class="sidebar-widget" style="background:#fff3cd;border:1px solid #ffc107">
                <h6 class="fw-bold"><i class="fas fa-exclamation-triangle text-warning me-2"></i>À ne pas soumettre</h6>
                <ul class="small mb-0 ps-3">
                    <li>Informations personnelles sur des individus</li>
                    <li>Contenus pornographiques ou violents</li>
                    <li>Discours haineux ou incitation à la violence</li>
                    <li>Publicités ou contenus commerciaux</li>
                </ul>
            </div>

            <div class="sidebar-widget">
                <h6 class="fw-bold mb-3"><i class="fas fa-clock me-2 text-primary"></i>Délai de traitement</h6>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-success">Urgent</span>
                    <small>24h pour les sujets critiques</small>
                </div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark">Normal</span>
                    <small>48-72h pour les sujets courants</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-secondary">File</span>
                    <small>+72h selon la charge</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('soumettreForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi en cours...';
    
    try {
        const formData = new FormData(this);
        const response = await fetch(this.action, { method: 'POST', body: formData });
        const data = await response.json();
        
        if (data.success) {
            document.querySelector('.card-body').innerHTML = `
                <div class="text-center py-5">
                    <div class="mb-4" style="font-size:4rem">🎉</div>
                    <h3 class="text-success fw-bold">Soumission envoyée !</h3>
                    <p class="text-muted lead">${data.message}</p>
                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <a href="${SITE_URL}" class="btn btn-primary">Retour à l'accueil</a>
                        <a href="${SITE_URL}/pages/soumettre.php" class="btn btn-outline-secondary">Soumettre une autre</a>
                    </div>
                </div>`;
        } else {
            alert('Erreur: ' + data.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Soumettre pour vérification';
        }
    } catch(err) {
        alert('Une erreur est survenue. Veuillez réessayer.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Soumettre pour vérification';
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
