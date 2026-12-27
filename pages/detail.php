<?php
require_once __DIR__ . '/../includes/functions.php';
$db = Database::getInstance();

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: ' . SITE_URL . '/pages/informations.php'); exit; }

$info = $db->fetchOne("
    SELECT i.*, 
           c.nom as cat_nom, c.couleur as cat_couleur, c.icone as cat_icone, c.slug as cat_slug,
           ua.nom as auteur_nom, ua.prenom as auteur_prenom,
           uv.nom as verif_nom, uv.prenom as verif_prenom, uv.bio as verif_bio, uv.avatar as verif_avatar
    FROM informations i
    LEFT JOIN categories c ON i.categorie_id = c.id
    LEFT JOIN utilisateurs ua ON i.auteur_soumission = ua.id
    LEFT JOIN utilisateurs uv ON i.verificateur_id = uv.id
    WHERE i.slug = :slug
", ['slug' => $slug]);

if (!$info) { http_response_code(404); die('<h1>404 - Information introuvable</h1>'); }

// Incrémenter les vues
incrementVues($info['id']);

$pageTitle = truncate($info['titre'], 60);
$statutInfo = getStatutInfo($info['statut_verification']);
$graviteInfo = getGraviteInfo($info['niveau_gravite']);

// Tags
$tags = $db->fetchAll("
    SELECT t.* FROM tags t
    JOIN information_tags it ON t.id = it.tag_id
    WHERE it.information_id = :id
", ['id' => $info['id']]);

// Commentaires approuvés
$commentaires = $db->fetchAll("
    SELECT c.*, u.nom as user_nom, u.prenom as user_prenom, u.avatar as user_avatar
    FROM commentaires c
    LEFT JOIN utilisateurs u ON c.utilisateur_id = u.id
    WHERE c.information_id = :id AND c.statut = 'approuve' AND c.parent_id IS NULL
    ORDER BY c.date_creation DESC
", ['id' => $info['id']]);

// Stats de vote
$voteStats = $db->fetchOne("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN vote='vrai' THEN 1 ELSE 0 END) as vrai,
        SUM(CASE WHEN vote='faux' THEN 1 ELSE 0 END) as faux,
        SUM(CASE WHEN vote='pas_sur' THEN 1 ELSE 0 END) as pas_sur
    FROM votes WHERE information_id = :id
", ['id' => $info['id']]);

// Vote de l'utilisateur connecté
$monVote = null;
if (isLoggedIn()) {
    $mv = $db->fetchOne("SELECT vote FROM votes WHERE information_id = :id AND utilisateur_id = :uid",
        ['id' => $info['id'], 'uid' => $_SESSION['user_id']]);
    $monVote = $mv ? $mv['vote'] : null;
}

// Informations similaires
$similaires = $db->fetchAll("
    SELECT i.titre, i.slug, i.statut_verification, i.vues
    FROM informations i
    WHERE i.categorie_id = :cat AND i.id != :id AND i.statut_verification != 'en_attente'
    ORDER BY i.vues DESC LIMIT 4
", ['cat' => $info['categorie_id'] ?? 0, 'id' => $info['id']]);

include __DIR__ . '/../includes/header.php';

$total_votes = max(1, (int)($voteStats['total'] ?? 0));
$pct_vrai  = round(($voteStats['vrai']   ?? 0) / $total_votes * 100);
$pct_faux  = round(($voteStats['faux']   ?? 0) / $total_votes * 100);
$pct_pasur = round(($voteStats['pas_sur'] ?? 0) / $total_votes * 100);
?>

<!-- Breadcrumb -->
<div class="py-3 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>"><i class="fas fa-home"></i> Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/pages/informations.php">Fact-Checks</a></li>
                <?php if ($info['cat_nom']): ?>
                <li class="breadcrumb-item">
                    <a href="<?= SITE_URL ?>/pages/categorie.php?slug=<?= $info['cat_slug'] ?>"><?= htmlspecialchars($info['cat_nom']) ?></a>
                </li>
                <?php endif; ?>
                <li class="breadcrumb-item active text-truncate" style="max-width:200px"><?= htmlspecialchars(truncate($info['titre'], 40)) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row">
        <!-- Contenu principal -->
        <div class="col-lg-8">
            <article class="info-detail-header">
                <!-- En-tête article -->
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?= renderStatutBadge($info['statut_verification'], 'lg') ?>
                    <?php if ($info['cat_nom']): ?>
                    <span class="badge-statut" style="background:<?= $info['cat_couleur'] ?>22;color:<?= $info['cat_couleur'] ?>">
                        <i class="<?= $info['cat_icone'] ?>"></i> <?= htmlspecialchars($info['cat_nom']) ?>
                    </span>
                    <?php endif; ?>
                    <span class="badge-statut badge-<?= $graviteInfo['class'] === 'orange' ? 'warning' : $graviteInfo['class'] ?>">
                        <i class="fas fa-exclamation-triangle me-1"></i>Gravité: <?= $graviteInfo['label'] ?>
                    </span>
                    <?php if ($info['province_rdc']): ?>
                    <span class="province-badge">
                        <i class="fas fa-map-marker-alt"></i><?= htmlspecialchars($info['province_rdc']) ?>
                    </span>
                    <?php endif; ?>
                </div>

                <h1 class="h3 mb-3"><?= htmlspecialchars($info['titre']) ?></h1>

                <!-- Méta -->
                <div class="d-flex flex-wrap align-items-center gap-3 mb-3 text-muted small">
                    <span><i class="fab fa-<?= strtolower(str_replace([' ','/'],'', $info['reseau_social'])) ?> me-1"></i><?= $info['reseau_social'] ?></span>
                    <span><i class="fas fa-eye me-1"></i><?= number_format($info['vues']) ?> vues</span>
                    <span><i class="fas fa-clock me-1"></i><?= formatDate($info['date_soumission'], 'd/m/Y à H:i') ?></span>
                    <span><i class="fas fa-flag me-1"></i><?= $info['signalements'] ?> signalement(s)</span>
                    <?php if ($info['langue'] && $info['langue'] !== 'fr'): ?>
                    <span><i class="fas fa-language me-1"></i>Langue: <?= strtoupper($info['langue']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Image -->
                <?php if ($info['image_url'] || $info['image_locale']): ?>
                <div class="info-detail-image mb-4">
                    <img src="<?= $info['image_locale'] ? UPLOAD_URL . $info['image_locale'] : htmlspecialchars($info['image_url']) ?>"
                         alt="<?= htmlspecialchars($info['titre']) ?>" loading="lazy" class="w-100">
                </div>
                <?php endif; ?>

                <!-- Source originale -->
                <?php if ($info['url_source']): ?>
                <div class="source-box mb-3">
                    <small class="text-muted d-block mb-1"><i class="fas fa-link me-1"></i><strong>Source originale :</strong></small>
                    <a href="<?= htmlspecialchars($info['url_source']) ?>" target="_blank" rel="noopener" class="small">
                        <?= htmlspecialchars($info['url_source']) ?>
                        <i class="fas fa-external-link-alt ms-1 small"></i>
                    </a>
                </div>
                <?php endif; ?>

                <!-- Contenu -->
                <div class="info-contenu mb-4">
                    <h5 class="fw-bold border-bottom pb-2 mb-3">
                        <i class="fas fa-quote-left me-2 text-muted"></i>Information signalée
                    </h5>
                    <div class="p-3 bg-light border-start border-4 border-secondary rounded">
                        <?= nl2br(htmlspecialchars($info['contenu'])) ?>
                    </div>
                </div>

                <!-- VERDICT -->
                <?php if ($info['statut_verification'] !== 'en_attente'): ?>
                <div class="info-verdict-box verdict-<?= $info['statut_verification'] ?>">
                    <div class="verdict-icon" style="color:<?= $statutInfo['bg'] ?>">
                        <i class="<?= $statutInfo['icon'] ?>"></i>
                    </div>
                    <div class="verdict-content">
                        <h5 style="color:<?= $statutInfo['bg'] ?>">
                            Verdict : <?= $statutInfo['label'] ?>
                        </h5>
                        <?php if ($info['explication_verification']): ?>
                        <p class="mb-2"><?= nl2br(htmlspecialchars($info['explication_verification'])) ?></p>
                        <?php endif; ?>
                        <?php if ($info['date_verification']): ?>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Vérifié le <?= formatDate($info['date_verification'], 'd/m/Y') ?>
                            <?php if ($info['verif_nom']): ?>
                            par <strong><?= htmlspecialchars($info['verif_prenom'] . ' ' . $info['verif_nom']) ?></strong>
                            <?php endif; ?>
                        </small>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Sources de vérification -->
                <?php if ($info['sources_verification']): ?>
                <div class="mb-4">
                    <h5 class="fw-bold border-bottom pb-2 mb-3">
                        <i class="fas fa-book me-2 text-success"></i>Sources de vérification
                    </h5>
                    <div class="p-3 bg-success bg-opacity-10 rounded border border-success border-opacity-25">
                        <?= nl2br(htmlspecialchars($info['sources_verification'])) ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php else: ?>
                <div class="info-verdict-box verdict-en_attente">
                    <div class="verdict-icon" style="color:#f39c12"><i class="fas fa-hourglass-half"></i></div>
                    <div class="verdict-content">
                        <h5 style="color:#f39c12">En cours de vérification</h5>
                        <p>Notre équipe examine actuellement cette information. Le verdict sera publié sous peu.</p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Tags -->
                <?php if (!empty($tags)): ?>
                <div class="mb-3">
                    <i class="fas fa-tags me-2 text-muted"></i>
                    <?php foreach ($tags as $tag): ?>
                    <a href="<?= SITE_URL ?>/pages/recherche.php?q=<?= urlencode($tag['nom']) ?>" 
                       class="badge-statut badge-secondary me-1 text-decoration-none">
                        # <?= htmlspecialchars($tag['nom']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Partage -->
                <div class="border-top pt-3">
                    <span class="small text-muted me-2 fw-semibold">Partager :</span>
                    <?php $shareUrl = urlencode(SITE_URL . '/pages/detail.php?slug=' . $info['slug']); $shareTitle = urlencode($info['titre']); ?>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" class="btn btn-sm btn-outline-primary me-1"><i class="fab fa-facebook-f"></i> Facebook</a>
                    <a href="https://twitter.com/intent/tweet?url=<?= $shareUrl ?>&text=<?= $shareTitle ?>" target="_blank" class="btn btn-sm btn-outline-info me-1"><i class="fab fa-twitter"></i> Twitter</a>
                    <a href="https://wa.me/?text=<?= $shareTitle ?>%20<?= $shareUrl ?>" target="_blank" class="btn btn-sm btn-outline-success me-1"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    <button onclick="navigator.clipboard.writeText('<?= SITE_URL ?>/pages/detail.php?slug=<?= $info['slug'] ?>');this.textContent='Copié!'" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-link"></i> Copier
                    </button>
                </div>
            </article>

            <!-- Vérificateur -->
            <?php if ($info['verif_nom']): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body d-flex align-items-start gap-3">
                    <div style="width:55px;height:55px;border-radius:50%;overflow:hidden;flex-shrink:0;background:var(--primary);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:1.2rem">
                        <?php if ($info['verif_avatar']): ?>
                        <img src="<?= UPLOAD_URL . $info['verif_avatar'] ?>" style="width:100%;height:100%;object-fit:cover">
                        <?php else: ?>
                        <?= strtoupper(substr($info['verif_prenom'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="small text-muted"><i class="fas fa-user-check me-1 text-success"></i>Vérifié par</div>
                        <strong><?= htmlspecialchars($info['verif_prenom'] . ' ' . $info['verif_nom']) ?></strong>
                        <span class="badge-statut badge-success ms-2">Vérificateur</span>
                        <?php if ($info['verif_bio']): ?>
                        <p class="small text-muted mt-1 mb-0"><?= htmlspecialchars(truncate($info['verif_bio'], 120)) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- COMMENTAIRES -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-comments me-2 text-primary"></i>Commentaires (<?= count($commentaires) ?>)</h5>
                </div>
                <div class="card-body">
                    <!-- Formulaire -->
                    <form id="commentForm" class="mb-4">
                        <input type="hidden" name="information_id" value="<?= $info['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <h6 class="fw-semibold mb-3">Laisser un commentaire</h6>
                        <?php if (!isLoggedIn()): ?>
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <input type="text" name="nom_invite" class="form-control form-control-sm" placeholder="Votre nom *" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email_invite" class="form-control form-control-sm" placeholder="Votre email">
                            </div>
                        </div>
                        <?php endif; ?>
                        <textarea name="contenu" class="form-control form-control-sm mb-2" rows="3" 
                                  placeholder="Votre commentaire ou informations complémentaires..." required minlength="10"></textarea>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-paper-plane me-1"></i>Publier le commentaire
                        </button>
                        <small class="text-muted ms-2">Les commentaires sont modérés avant publication.</small>
                    </form>

                    <!-- Liste commentaires -->
                    <div id="commentsList">
                        <?php if (empty($commentaires)): ?>
                        <div class="text-center py-3 text-muted">
                            <i class="fas fa-comment-slash fa-2x mb-2 d-block"></i>
                            Soyez le premier à commenter !
                        </div>
                        <?php else: ?>
                        <?php foreach ($commentaires as $cmt): ?>
                        <div class="comment-item">
                            <div class="d-flex gap-2 mb-2">
                                <div class="comment-avatar">
                                    <?php if ($cmt['user_avatar']): ?>
                                    <img src="<?= UPLOAD_URL . $cmt['user_avatar'] ?>" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                                    <?php else: ?>
                                    <?= strtoupper(substr($cmt['user_prenom'] ?? $cmt['nom_invite'] ?? 'A', 0, 1)) ?>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="comment-author">
                                        <?= htmlspecialchars($cmt['user_prenom'] ? $cmt['user_prenom'].' '.$cmt['user_nom'] : ($cmt['nom_invite'] ?? 'Anonyme')) ?>
                                    </div>
                                    <div class="comment-date"><?= timeAgo($cmt['date_creation']) ?></div>
                                </div>
                            </div>
                            <div class="comment-text"><?= nl2br(htmlspecialchars($cmt['contenu'])) ?></div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="col-lg-4">
            <!-- Vote communautaire -->
            <div class="sidebar-widget">
                <div class="widget-title"><i class="fas fa-poll"></i> Vote communautaire</div>
                <div class="vote-widget">
                    <p class="small text-muted mb-3">Selon vous, cette information est :</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center mb-3">
                        <button class="vote-btn vote-vrai <?= $monVote==='vrai'?'selected':'' ?>" 
                                data-vote="vrai" data-info-id="<?= $info['id'] ?>">
                            <i class="fas fa-check me-1"></i>Vraie
                        </button>
                        <button class="vote-btn vote-faux <?= $monVote==='faux'?'selected':'' ?>"
                                data-vote="faux" data-info-id="<?= $info['id'] ?>">
                            <i class="fas fa-times me-1"></i>Fausse
                        </button>
                        <button class="vote-btn vote-pasur <?= $monVote==='pas_sur'?'selected':'' ?>"
                                data-vote="pas_sur" data-info-id="<?= $info['id'] ?>">
                            <i class="fas fa-question me-1"></i>Pas sûr
                        </button>
                    </div>
                    <!-- Barres de vote -->
                    <div class="text-start">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-success fw-semibold">Vraie</span>
                            <span id="voteBarVraiPct"><?= $pct_vrai ?>%</span>
                        </div>
                        <div class="vote-bar mb-2">
                            <div class="vote-fill bg-success" id="voteBarVrai" style="width:<?= $pct_vrai ?>%"></div>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-danger fw-semibold">Fausse</span>
                            <span id="voteBarFauxPct"><?= $pct_faux ?>%</span>
                        </div>
                        <div class="vote-bar mb-2">
                            <div class="vote-fill bg-danger" id="voteBarFaux" style="width:<?= $pct_faux ?>%"></div>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-warning fw-semibold">Pas sûr</span>
                            <span id="voteBarPasSurPct"><?= $pct_pasur ?>%</span>
                        </div>
                        <div class="vote-bar mb-2">
                            <div class="vote-fill bg-warning" id="voteBarPasSur" style="width:<?= $pct_pasur ?>%"></div>
                        </div>
                        <div class="text-center text-muted small" id="totalVotes">
                            <?= ($voteStats['total'] ?? 0) ?> vote<?= ($voteStats['total'] ?? 0) > 1 ? 's' : '' ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Signalement -->
            <div class="sidebar-widget">
                <div class="widget-title"><i class="fas fa-flag"></i> Signaler</div>
                <p class="small text-muted">Pensez-vous que cette information est mal classifiée ou pose un problème ?</p>
                <button class="btn btn-outline-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#signalerModal">
                    <i class="fas fa-flag me-1"></i>Signaler un problème
                </button>
            </div>

            <!-- Informations similaires -->
            <?php if (!empty($similaires)): ?>
            <div class="sidebar-widget">
                <div class="widget-title"><i class="fas fa-layer-group"></i> Similaires</div>
                <?php foreach ($similaires as $sim):
                    $simStatut = getStatutInfo($sim['statut_verification']);
                ?>
                <div class="trending-item">
                    <div class="trending-num" style="background:<?= $simStatut['bg'] ?>">
                        <i class="<?= $simStatut['icon'] ?>" style="font-size:0.7rem"></i>
                    </div>
                    <div>
                        <a href="<?= SITE_URL ?>/pages/detail.php?slug=<?= $sim['slug'] ?>" class="trending-title d-block">
                            <?= htmlspecialchars(truncate($sim['titre'], 60)) ?>
                        </a>
                        <div class="trending-meta"><i class="fas fa-eye me-1"></i><?= number_format($sim['vues']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Signalement -->
<div class="modal fade" id="signalerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-flag me-2 text-danger"></i>Signaler un problème</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Raison du signalement</label>
                    <select class="form-select" id="raisonSignalement">
                        <option value="desinformation">Désinformation</option>
                        <option value="discours_haineux">Discours haineux</option>
                        <option value="violence">Contenu violent</option>
                        <option value="spam">Spam</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description (optionnel)</label>
                    <textarea class="form-control" id="descSignalement" rows="3" placeholder="Précisez votre signalement..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="signalerBtn" data-info-id="<?= $info['id'] ?>">
                    <i class="fas fa-flag me-1"></i>Confirmer le signalement
                </button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
