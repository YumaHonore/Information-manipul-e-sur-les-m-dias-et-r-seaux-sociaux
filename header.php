<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= getParam('meta_description', 'Plateforme de vérification des faits en RDC') ?>">
    <meta name="keywords" content="fake news, désinformation, RDC, Congo, fact-check, vérification">
    <meta property="og:title" content="<?= isset($pageTitle) ? $pageTitle . ' | ' : '' ?><?= SITE_NAME ?>">
    <meta property="og:description" content="<?= getParam('meta_description') ?>">
    <meta property="og:image" content="<?= SITE_URL ?>/public/images/og-image.png">
    <title><?= isset($pageTitle) ? $pageTitle . ' | ' : '' ?><?= SITE_NAME ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- CSS Principal -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/public/css/style.css">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= SITE_URL ?>/public/images/favicon.png">
</head>
<body>

<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
<div class="alert-flash alert alert-<?= $flash['type'] === 'error' ? 'danger' : ($flash['type'] === 'success' ? 'success' : 'info') ?> alert-dismissible fade show fixed-top m-3 shadow" role="alert" style="z-index:9999;max-width:400px;right:0;left:auto;">
    <i class="fas fa-<?= $flash['type'] === 'error' ? 'exclamation-triangle' : 'check-circle' ?>"></i>
    <?= htmlspecialchars($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="<?= SITE_URL ?>">
            <div class="brand-icon me-2">
                <i class="fas fa-search"></i>
            </div>
            <div>
                <span class="brand-name"><?= SITE_NAME ?></span>
                <small class="d-block brand-slogan">La vérité avant tout</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>"><i class="fas fa-home"></i> Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/pages/informations.php"><i class="fas fa-list"></i> Fact-Checks</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-th-large"></i> Catégories
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <?php
                        $dbh = Database::getInstance();
                        $cats = $dbh->fetchAll("SELECT * FROM categories WHERE actif = 1 ORDER BY ordre LIMIT 10");
                        foreach ($cats as $cat):
                        ?>
                        <li>
                            <a class="dropdown-item" href="<?= SITE_URL ?>/pages/categorie.php?slug=<?= $cat['slug'] ?>">
                                <i class="<?= $cat['icone'] ?>" style="color:<?= $cat['couleur'] ?>"></i> <?= htmlspecialchars($cat['nom']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/pages/statistiques.php"><i class="fas fa-chart-bar"></i> Statistiques</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/pages/sources.php"><i class="fas fa-newspaper"></i> Sources fiables</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-soumettre ms-2" href="<?= SITE_URL ?>/pages/soumettre.php">
                        <i class="fas fa-plus-circle"></i> Soumettre
                    </a>
                </li>
            </ul>

            <!-- Recherche -->
            <form class="d-flex me-3" action="<?= SITE_URL ?>/pages/recherche.php" method="GET">
                <div class="input-group search-nav">
                    <input class="form-control" type="search" name="q" placeholder="Rechercher..." 
                           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                    <button class="btn btn-search" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>

            <!-- Utilisateur -->
            <?php if (isLoggedIn()): ?>
            <ul class="navbar-nav">
                <?php if (isAdmin() || isVerificateur()): ?>
                <li class="nav-item me-2">
                    <a class="nav-link btn-admin" href="<?= SITE_URL ?>/admin/">
                        <i class="fas fa-cogs"></i> Admin
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                        <?php $cu = getCurrentUser(); ?>
                        <div class="user-avatar-nav me-2">
                            <?php if ($cu && $cu['avatar']): ?>
                                <img src="<?= UPLOAD_URL . $cu['avatar'] ?>" alt="Avatar">
                            <?php else: ?>
                                <i class="fas fa-user-circle"></i>
                            <?php endif; ?>
                        </div>
                        <span><?= htmlspecialchars($_SESSION['user_prenom'] ?? '') ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/pages/profil.php"><i class="fas fa-user"></i> Mon profil</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/pages/mes-soumissions.php"><i class="fas fa-file-alt"></i> Mes soumissions</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/api/auth.php?action=logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    </ul>
                </li>
            </ul>
            <?php else: ?>
            <div class="d-flex gap-2">
                <a href="<?= SITE_URL ?>/pages/login.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-in-alt"></i> Connexion
                </a>
                <a href="<?= SITE_URL ?>/pages/register.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-user-plus"></i> Inscription
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Bandeau d'alerte si en maintenance -->
<?php if (getParam('maintenance') === '1'): ?>
<div class="alert alert-warning text-center mb-0 py-2" role="alert">
    <i class="fas fa-tools"></i> <strong>Mode maintenance activé</strong> - Le site est temporairement en maintenance.
</div>
<?php endif; ?>
