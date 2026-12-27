<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$infoId = (int)($input['information_id'] ?? 0);
$vote   = sanitize($input['vote'] ?? '');

if (!$infoId || !in_array($vote, ['vrai', 'faux', 'pas_sur'])) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$db = Database::getInstance();

// Vérifier que l'information existe
$info = $db->fetchOne("SELECT id FROM informations WHERE id = :id", ['id' => $infoId]);
if (!$info) {
    echo json_encode(['success' => false, 'message' => 'Information introuvable']);
    exit;
}

$ip = getClientIP();
$userId = isLoggedIn() ? $_SESSION['user_id'] : null;

// Vérifier si déjà voté
if ($userId) {
    $existing = $db->fetchOne(
        "SELECT id FROM votes WHERE information_id = :id AND utilisateur_id = :uid",
        ['id' => $infoId, 'uid' => $userId]
    );
} else {
    $existing = $db->fetchOne(
        "SELECT id FROM votes WHERE information_id = :id AND ip_address = :ip AND utilisateur_id IS NULL",
        ['id' => $infoId, 'ip' => $ip]
    );
}

if ($existing) {
    // Mettre à jour le vote
    $db->query(
        "UPDATE votes SET vote = :vote WHERE id = :id",
        ['vote' => $vote, 'id' => $existing['id']]
    );
    $message = 'Votre vote a été mis à jour';
} else {
    // Nouveau vote
    $db->insert('votes', [
        'information_id' => $infoId,
        'utilisateur_id' => $userId,
        'ip_address'     => $ip,
        'vote'           => $vote,
    ]);
    $message = 'Vote enregistré avec succès';
}

// Récupérer les stats de vote mises à jour
$stats = $db->fetchOne("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN vote='vrai' THEN 1 ELSE 0 END) as vrai,
        SUM(CASE WHEN vote='faux' THEN 1 ELSE 0 END) as faux,
        SUM(CASE WHEN vote='pas_sur' THEN 1 ELSE 0 END) as pas_sur
    FROM votes WHERE information_id = :id
", ['id' => $infoId]);

echo json_encode([
    'success' => true,
    'message' => $message,
    'stats'   => $stats
]);
?>
