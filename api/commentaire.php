<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$db = Database::getInstance();
$infoId  = (int)($_POST['information_id'] ?? 0);
$contenu = sanitize($_POST['contenu'] ?? '');

if (!$infoId || strlen($contenu) < 5) {
    echo json_encode(['success' => false, 'message' => 'Données invalides (commentaire trop court)']);
    exit;
}

// Vérifier info existe
$info = $db->fetchOne("SELECT id FROM informations WHERE id = :id", ['id' => $infoId]);
if (!$info) {
    echo json_encode(['success' => false, 'message' => 'Information introuvable']);
    exit;
}

$moderation = getParam('moderation_commentaires', '1') === '1';
$statut = $moderation ? 'en_attente' : 'approuve';

$nomInvite   = null;
$emailInvite = null;
$userId      = null;

if (isLoggedIn()) {
    $userId = $_SESSION['user_id'];
} else {
    $nomInvite   = sanitize($_POST['nom_invite'] ?? 'Anonyme');
    $emailInvite = filter_input(INPUT_POST, 'email_invite', FILTER_SANITIZE_EMAIL);
}

$id = $db->insert('commentaires', [
    'information_id' => $infoId,
    'utilisateur_id' => $userId,
    'nom_invite'     => $nomInvite,
    'email_invite'   => $emailInvite,
    'contenu'        => $contenu,
    'statut'         => $statut,
]);

$message = $moderation 
    ? 'Commentaire soumis et en attente de modération. Merci !'
    : 'Commentaire publié avec succès.';

echo json_encode([
    'success'  => true,
    'id'       => $id,
    'approved' => !$moderation,
    'message'  => $message,
    'comment'  => [
        'nom'    => isLoggedIn() ? ($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']) : $nomInvite,
        'contenu'=> $contenu
    ]
]);
?>
