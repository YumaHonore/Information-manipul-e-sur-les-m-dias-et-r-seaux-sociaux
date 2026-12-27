<nav class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <div style="width:35px;height:35px;background:#e63946;border-radius:8px;display:flex;align-items:center;justify-content:center">
                <i class="fas fa-search text-white"></i>
            </div>
            <div>
                <div class="brand-text">FakeChecker RDC</div>
                <small style="color:rgba(255,255,255,0.4);font-size:0.7rem">Panel Admin</small>
            </div>
        </div>
    </div>

    <nav class="mt-2">
        <div class="nav-section">Principal</div>
        <a href="<?= SITE_URL ?>/admin/" class="nav-link <?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>">
            <i class="fas fa-tachometer-alt"></i> Tableau de bord
        </a>
        <a href="<?= SITE_URL ?>/admin/informations.php" class="nav-link <?= str_contains(basename($_SERVER['PHP_SELF']),'info')?'active':'' ?>">
            <i class="fas fa-newspaper"></i> Informations
            <?php
            $db2 = Database::getInstance();
            $att = $db2->count("SELECT COUNT(*) FROM informations WHERE statut_verification='en_attente'");
            if ($att > 0) echo "<span class='badge bg-warning text-dark ms-auto'>$att</span>";
            ?>
        </a>
        <a href="<?= SITE_URL ?>/admin/verifier.php" class="nav-link <?= str_contains(basename($_SERVER['PHP_SELF']),'verifier')?'active':'' ?>">
            <i class="fas fa-check-double"></i> Vérifier infos
        </a>
        <a href="<?= SITE_URL ?>/admin/commentaires.php" class="nav-link <?= str_contains(basename($_SERVER['PHP_SELF']),'comment')?'active':'' ?>">
            <i class="fas fa-comments"></i> Commentaires
            <?php
            $cmts = $db2->count("SELECT COUNT(*) FROM commentaires WHERE statut='en_attente'");
            if ($cmts > 0) echo "<span class='badge bg-info ms-auto'>$cmts</span>";
            ?>
        </a>
        <a href="<?= SITE_URL ?>/admin/signalements.php" class="nav-link <?= str_contains(basename($_SERVER['PHP_SELF']),'signal')?'active':'' ?>">
            <i class="fas fa-flag"></i> Signalements
            <?php
            $sigs = $db2->count("SELECT COUNT(*) FROM signalements WHERE statut='nouveau'");
            if ($sigs > 0) echo "<span class='badge bg-danger ms-auto'>$sigs</span>";
            ?>
        </a>

        <div class="nav-section">Gestion</div>
        <a href="<?= SITE_URL ?>/admin/utilisateurs.php" class="nav-link <?= str_contains(basename($_SERVER['PHP_SELF']),'util')?'active':'' ?>">
            <i class="fas fa-users"></i> Utilisateurs
        </a>
        <a href="<?= SITE_URL ?>/admin/categories.php" class="nav-link <?= str_contains(basename($_SERVER['PHP_SELF']),'categ')?'active':'' ?>">
            <i class="fas fa-tags"></i> Catégories
        </a>
        <a href="<?= SITE_URL ?>/admin/sources.php" class="nav-link <?= str_contains(basename($_SERVER['PHP_SELF']),'source')?'active':'' ?>">
            <i class="fas fa-newspaper"></i> Sources fiables
        </a>

        <?php if (isAdmin()): ?>
        <div class="nav-section">Administration</div>
        <a href="<?= SITE_URL ?>/admin/statistiques.php" class="nav-link">
            <i class="fas fa-chart-bar"></i> Statistiques
        </a>
        <a href="<?= SITE_URL ?>/admin/parametres.php" class="nav-link <?= str_contains(basename($_SERVER['PHP_SELF']),'param')?'active':'' ?>">
            <i class="fas fa-cogs"></i> Paramètres
        </a>
        <?php endif; ?>

        <div class="nav-section">Compte</div>
        <a href="<?= SITE_URL ?>" class="nav-link" target="_blank">
            <i class="fas fa-external-link-alt"></i> Voir le site
        </a>
        <a href="<?= SITE_URL ?>/api/auth.php?action=logout" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </nav>
</nav>
