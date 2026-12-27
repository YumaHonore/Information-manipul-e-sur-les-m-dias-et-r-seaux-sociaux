<?php require_once __DIR__ . '/../includes/functions.php'; $pageTitle = "Politique de confidentialité"; include __DIR__ . '/../includes/header.php'; ?>
<div class="py-4 bg-white border-bottom"><div class="container"><h1 class="h3 mt-2">Politique de confidentialité</h1></div></div>
<div class="container py-5"><div class="col-lg-8 mx-auto">
<div class="card border-0 shadow-sm p-4">
<h4>1. Collecte des données</h4>
<p>FakeChecker RDC collecte uniquement les données nécessaires au fonctionnement de la plateforme : nom, email, province lors de l'inscription. Les soumissions d'informations peuvent être anonymes.</p>
<h4>2. Utilisation des données</h4>
<p>Vos données sont utilisées uniquement pour votre identification sur la plateforme et ne sont jamais vendues à des tiers.</p>
<h4>3. Sécurité</h4>
<p>Les mots de passe sont cryptés avec BCrypt. Les communications sont sécurisées par HTTPS.</p>
<h4>4. Vos droits</h4>
<p>Vous pouvez demander la suppression de votre compte et de vos données en nous contactant à <?= getParam('site_email') ?>.</p>
<h4>5. Cookies</h4>
<p>Nous utilisons des cookies de session pour maintenir votre connexion. Aucun cookie de tracking tiers n'est utilisé.</p>
</div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
