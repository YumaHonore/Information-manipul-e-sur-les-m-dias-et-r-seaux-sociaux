<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Connexion";
if (isLoggedIn()) redirect(SITE_URL);
include __DIR__ . '/../includes/header.php';
?>
<div class="min-vh-100 d-flex align-items-center py-5" style="background: linear-gradient(135deg, #1a3a5c 0%, #1a1a2e 100%);">
    <div class="container">
        <div class="card-auth">
            <div class="auth-logo"><i class="fas fa-search"></i></div>
            <h2 class="text-center fw-bold mb-1">Connexion</h2>
            <p class="text-center text-muted mb-4">Accédez à votre espace FakeChecker RDC</p>
            
            <div id="alertBox"></div>
            
            <form id="loginForm">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" class="form-control" name="email" required placeholder="votre@email.com" autocomplete="email">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" class="form-control" name="mot_de_passe" id="passwordInput" required placeholder="••••••••" autocomplete="current-password">
                        <button type="button" class="input-group-text" onclick="togglePassword()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold" id="loginBtn">
                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                </button>
            </form>
            
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-2">Pas encore de compte ? <a href="<?= SITE_URL ?>/pages/register.php" class="fw-semibold text-primary">S'inscrire</a></p>
                <small class="text-muted">
                    <strong>Compte test :</strong> admin@fakechecker-rdc.cd / Admin@2024!
                </small>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') { input.type = 'text'; icon.className = 'fas fa-eye-slash'; }
    else { input.type = 'password'; icon.className = 'fas fa-eye'; }
}

document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Connexion...';
    
    const alertBox = document.getElementById('alertBox');
    alertBox.innerHTML = '';

    try {
        const formData = new FormData(this);
        formData.append('action', 'login');
        const response = await fetch(`${SITE_URL}/api/auth.php`, { method: 'POST', body: formData });
        const data = await response.json();
        
        if (data.success) {
            alertBox.innerHTML = `<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>${data.message}</div>`;
            setTimeout(() => { window.location.href = data.redirect || '${SITE_URL}'; }, 800);
        } else {
            alertBox.innerHTML = `<div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>${data.message}</div>`;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i>Se connecter';
        }
    } catch(err) {
        alertBox.innerHTML = `<div class="alert alert-danger">Erreur de connexion. Réessayez.</div>`;
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i>Se connecter';
    }
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
