<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Inscription";
if (isLoggedIn()) redirect(SITE_URL);
$provinces = ['Kinshasa','Kongo-Central','Kwango','Kwilu','Mai-Ndombe','Kasaï','Kasaï-Central','Kasaï-Oriental','Lomami','Sankuru','Maniema','Sud-Kivu','Nord-Kivu','Ituri','Haut-Uélé','Bas-Uélé','Nord-Ubangi','Sud-Ubangi','Équateur','Mongala','Tshuapa','Tshopo','Haut-Lomami','Tanganyika','Haut-Katanga','Lualaba'];
include __DIR__ . '/../includes/header.php';
?>
<div class="min-vh-100 d-flex align-items-center py-5" style="background: linear-gradient(135deg, #1a3a5c 0%, #1a1a2e 100%);">
    <div class="container">
        <div class="card-auth" style="max-width:600px">
            <div class="auth-logo"><i class="fas fa-user-plus"></i></div>
            <h2 class="text-center fw-bold mb-1">Créer un compte</h2>
            <p class="text-center text-muted mb-4">Rejoignez la communauté FakeChecker RDC</p>
            
            <div id="alertBox"></div>
            
            <form id="registerForm">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prénom *</label>
                        <input type="text" class="form-control" name="prenom" required placeholder="Jean-Pierre" minlength="2">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nom *</label>
                        <input type="text" class="form-control" name="nom" required placeholder="Mukendi" minlength="2">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Email *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" class="form-control" name="email" required placeholder="jean@example.cd">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="tel" class="form-control" name="telephone" placeholder="+243 XXX XXX XXX">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ville</label>
                        <input type="text" class="form-control" name="ville" placeholder="Kinshasa">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Province</label>
                        <select class="form-select" name="province">
                            <option value="">-- Sélectionner votre province --</option>
                            <?php foreach ($provinces as $p): ?>
                            <option value="<?= $p ?>"><?= $p ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mot de passe *</label>
                        <input type="password" class="form-control" name="mot_de_passe" id="pwd1" required minlength="8" placeholder="Min. 8 caractères">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Confirmer *</label>
                        <input type="password" class="form-control" name="confirm_password" id="pwd2" required placeholder="Retapez le mot de passe">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label small" for="terms">
                                J'accepte les <a href="<?= SITE_URL ?>/pages/cgv.php" target="_blank">conditions d'utilisation</a> et la 
                                <a href="<?= SITE_URL ?>/pages/politique.php" target="_blank">politique de confidentialité</a>
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold" id="registerBtn">
                            <i class="fas fa-user-plus me-2"></i>Créer mon compte
                        </button>
                    </div>
                </div>
            </form>
            
            <hr class="my-3">
            <p class="text-center mb-0">Déjà membre ? <a href="<?= SITE_URL ?>/pages/login.php" class="fw-semibold text-primary">Se connecter</a></p>
        </div>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const alertBox = document.getElementById('alertBox');
    alertBox.innerHTML = '';
    
    const pwd1 = document.getElementById('pwd1').value;
    const pwd2 = document.getElementById('pwd2').value;
    if (pwd1 !== pwd2) {
        alertBox.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>Les mots de passe ne correspondent pas.</div>';
        return;
    }
    
    const btn = document.getElementById('registerBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Création...';

    try {
        const formData = new FormData(this);
        formData.append('action', 'register');
        const response = await fetch(`${SITE_URL}/api/auth.php`, { method: 'POST', body: formData });
        const data = await response.json();
        
        if (data.success) {
            alertBox.innerHTML = `<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>${data.message}</div>`;
            setTimeout(() => window.location.href = `${SITE_URL}`, 1500);
        } else {
            alertBox.innerHTML = `<div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>${data.message}</div>`;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-user-plus me-2"></i>Créer mon compte';
        }
    } catch(err) {
        alertBox.innerHTML = '<div class="alert alert-danger">Erreur. Réessayez.</div>';
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-user-plus me-2"></i>Créer mon compte';
    }
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
