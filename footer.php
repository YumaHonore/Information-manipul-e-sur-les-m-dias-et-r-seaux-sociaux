
<!-- Footer -->
<footer class="footer mt-auto">
    <!-- Stats Bar -->
    <div class="footer-stats">
        <div class="container">
            <div class="row text-center py-4">
                <?php $stats = getStatsGlobales(); ?>
                <div class="col-6 col-md-3 mb-3 mb-md-0">
                    <div class="stat-item">
                        <div class="stat-number"><?= number_format($stats['total']) ?></div>
                        <div class="stat-label">Informations analysées</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-3 mb-md-0">
                    <div class="stat-item">
                        <div class="stat-number text-danger"><?= number_format($stats['fausses']) ?></div>
                        <div class="stat-label">Fausses informations</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-success"><?= number_format($stats['vraies']) ?></div>
                        <div class="stat-label">Informations vraies</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-info"><?= number_format($stats['utilisateurs']) ?></div>
                        <div class="stat-label">Membres actifs</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Principal -->
    <div class="footer-main">
        <div class="container">
            <div class="row py-5">
                <!-- À propos -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-brand mb-3">
                        <i class="fas fa-search me-2"></i>
                        <span class="fw-bold fs-5"><?= SITE_NAME ?></span>
                    </div>
                    <p class="text-muted">
                        Plateforme indépendante de vérification des faits et de lutte contre la désinformation 
                        en République Démocratique du Congo. Nous œuvrons pour une information fiable et vérifiée.
                    </p>
                    <div class="social-links mt-3">
                        <a href="<?= getParam('facebook_url') ?>" target="_blank" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?= getParam('twitter_url') ?>" target="_blank" class="social-btn twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-btn whatsapp"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Liens rapides -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="footer-title">Navigation</h6>
                    <ul class="footer-links">
                        <li><a href="<?= SITE_URL ?>"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/informations.php"><i class="fas fa-chevron-right"></i> Fact-Checks</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/statistiques.php"><i class="fas fa-chevron-right"></i> Statistiques</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/sources.php"><i class="fas fa-chevron-right"></i> Sources fiables</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/soumettre.php"><i class="fas fa-chevron-right"></i> Soumettre</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/a-propos.php"><i class="fas fa-chevron-right"></i> À propos</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>

                <!-- Catégories -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="footer-title">Catégories</h6>
                    <ul class="footer-links">
                        <?php
                        $dbh = Database::getInstance();
                        $cats = $dbh->fetchAll("SELECT * FROM categories WHERE actif = 1 ORDER BY ordre LIMIT 8");
                        foreach ($cats as $cat):
                        ?>
                        <li>
                            <a href="<?= SITE_URL ?>/pages/categorie.php?slug=<?= $cat['slug'] ?>">
                                <i class="<?= $cat['icone'] ?>" style="color:<?= $cat['couleur'] ?>"></i>
                                <?= htmlspecialchars($cat['nom']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="footer-title">Contact</h6>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= getParam('site_adresse', 'Kinshasa, RDC') ?></span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?= getParam('site_email') ?>"><?= getParam('site_email') ?></a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <span><?= getParam('site_telephone') ?></span>
                        </li>
                    </ul>
                    <div class="mt-3">
                        <h6 class="footer-title">Signaler une info</h6>
                        <a href="<?= SITE_URL ?>/pages/soumettre.php" class="btn btn-danger btn-sm w-100">
                            <i class="fas fa-flag"></i> Signaler une fake news
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center py-3">
                <div class="col-md-6 text-center text-md-start">
                    <small class="text-muted">
                        &copy; <?= date('Y') ?> <?= SITE_NAME ?> — Tous droits réservés
                    </small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small class="text-muted">
                        <a href="<?= SITE_URL ?>/pages/politique.php">Politique de confidentialité</a> |
                        <a href="<?= SITE_URL ?>/pages/cgv.php">Conditions d'utilisation</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bouton retour en haut -->
<button id="backToTop" class="btn btn-primary btn-back-top" title="Retour en haut">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<!-- JS Principal -->
<script src="<?= SITE_URL ?>/public/js/main.js"></script>

<script>
const SITE_URL = '<?= SITE_URL ?>';
</script>

<?php if (isset($extraJS)) echo $extraJS; ?>
</body>
</html>
