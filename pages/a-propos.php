<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "À propos";
include __DIR__ . '/../includes/header.php';
?>
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Accueil</a></li><li class="breadcrumb-item active">À propos</li></ol></nav>
        <h1 class="h3 mt-2">À propos de FakeChecker RDC</h1>
    </div>
</div>
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h4 class="fw-bold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Notre mission</h4>
                <p>FakeChecker RDC est une plateforme indépendante de vérification des faits dédiée à la lutte contre la désinformation en République Démocratique du Congo.</p>
                <p>Dans un contexte où les réseaux sociaux (WhatsApp, Facebook, TikTok) sont des vecteurs majeurs de fausses informations pouvant avoir des conséquences graves sur la société congolaise, notre équipe s'engage à vérifier et analyser les informations virales.</p>
                <h5 class="fw-bold mt-4 mb-3">Nos valeurs</h5>
                <div class="row g-3">
                    <?php
                    $vals = [['icon'=>'fas fa-balance-scale','color'=>'#2563a8','title'=>'Indépendance','text'=>'Aucune affiliation politique ou commerciale'],['icon'=>'fas fa-search','color'=>'#27ae60','title'=>'Rigueur','text'=>'Méthodes de vérification strictes et transparentes'],['icon'=>'fas fa-hands-helping','color'=>'#e74c3c','title'=>'Service public','text'=>'Gratuit et accessible à tous les Congolais'],['icon'=>'fas fa-globe-africa','color'=>'#fd7e14','title'=>'Ancrage local','text'=>'Focalisé sur les réalités de la RDC']];
                    foreach ($vals as $v):
                    ?>
                    <div class="col-6">
                        <div class="d-flex gap-2 p-3 bg-light rounded">
                            <i class="<?=$v['icon']?> mt-1" style="color:<?=$v['color']?>"></i>
                            <div><strong class="d-block"><?=$v['title']?></strong><small class="text-muted"><?=$v['text']?></small></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-bold mb-3"><i class="fas fa-cogs me-2 text-secondary"></i>Notre méthode</h4>
                <?php
                $steps = [['num'=>1,'title'=>'Collecte','desc'=>'Surveillance des réseaux sociaux et soumissions de nos utilisateurs'],['num'=>2,'title'=>'Vérification primaire','desc'=>'Évaluation initiale : source, contexte, plausibilité'],['num'=>3,'title'=>'Recherche approfondie','desc'=>'Consultation de sources officielles, experts, archives'],['num'=>4,'title'=>'Verdict','desc'=>'Classification et publication avec explication détaillée']];
                foreach ($steps as $s):
                ?>
                <div class="d-flex gap-3 mb-3">
                    <div style="width:36px;height:36px;border-radius:50%;background:#1a3a5c;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0"><?=$s['num']?></div>
                    <div><strong class="d-block"><?=$s['title']?></strong><p class="text-muted small mb-0"><?=$s['desc']?></p></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sidebar-widget">
                <div class="widget-title"><i class="fas fa-envelope"></i> Contact</div>
                <p class="small">Vous avez des questions, suggestions ou souhaitez rejoindre notre équipe ?</p>
                <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn-primary w-100 mb-2"><i class="fas fa-envelope me-1"></i>Nous contacter</a>
                <a href="<?= SITE_URL ?>/pages/soumettre.php" class="btn btn-danger w-100"><i class="fas fa-flag me-1"></i>Signaler une fake news</a>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
