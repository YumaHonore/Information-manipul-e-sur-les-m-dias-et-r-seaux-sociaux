<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Contact";
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simuler l'envoi (en production, utiliser mail() ou une bibliothèque SMTP)
    $success = true;
}
include __DIR__ . '/../includes/header.php';
?>
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h1 class="h3 mt-2">Contactez-nous</h1>
        <p class="text-muted">Notre équipe vous répond sous 24-48h</p>
    </div>
</div>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php if ($success): ?>
            <div class="alert alert-success text-center py-4">
                <i class="fas fa-check-circle fa-3x mb-3 d-block text-success"></i>
                <h4>Message envoyé !</h4>
                <p>Merci pour votre message. Nous vous répondrons dans les 24-48h.</p>
                <a href="<?= SITE_URL ?>" class="btn btn-primary">Retour à l'accueil</a>
            </div>
            <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label class="form-label fw-semibold">Nom *</label><input type="text" class="form-control" name="nom" required></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Email *</label><input type="email" class="form-control" name="email" required></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sujet *</label>
                            <select class="form-select" name="sujet" required>
                                <option value="">-- Choisir --</option>
                                <option>Signalement d'erreur sur un article</option>
                                <option>Demande de partenariat</option>
                                <option>Rejoindre l'équipe</option>
                                <option>Question générale</option>
                                <option>Autre</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Message *</label>
                            <textarea class="form-control" name="message" rows="5" required minlength="20"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <div class="sidebar-widget">
                <div class="widget-title"><i class="fas fa-map-marker-alt"></i>Nos coordonnées</div>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-danger"></i><?= getParam('site_adresse') ?></li>
                    <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i><a href="mailto:<?= getParam('site_email') ?>"><?= getParam('site_email') ?></a></li>
                    <li><i class="fas fa-phone me-2 text-success"></i><?= getParam('site_telephone') ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
