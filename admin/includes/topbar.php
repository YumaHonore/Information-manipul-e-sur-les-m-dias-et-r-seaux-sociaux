<div class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <span class="text-muted small">
                <?= isset($pageTitle) ? $pageTitle : 'Tableau de bord' ?> 
                <span class="text-muted">— FakeChecker RDC Admin</span>
            </span>
        </div>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-<?= isAdmin() ? 'danger' : 'primary' ?>">
            <i class="fas fa-<?= isAdmin() ? 'crown' : 'user-check' ?> me-1"></i>
            <?= ucfirst($_SESSION['user_role'] ?? 'user') ?>
        </span>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-user me-1"></i>
                <?= htmlspecialchars(($_SESSION['user_prenom'] ?? '') . ' ' . ($_SESSION['user_nom'] ?? '')) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= SITE_URL ?>/pages/profil.php"><i class="fas fa-user me-2"></i>Mon profil</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/api/auth.php?action=logout"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
            </ul>
        </div>
    </div>
</div>
