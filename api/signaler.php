<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$input  = json_decode(file_get_contents('php://input'), true);
$infoId = (int)($input['information_id'] ?? 0);
$raison = sanitize($input['raison'] ?? '');
$desc   = sanitize($input['description'] ?? '');

$validRaisons = ['desinformation','discours_haineux','violence','spam','pornographie','autre'];
if (!$infoId || !in_array($raison, $validRaisons)) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$db   = Database::getInstance();
$ip   = getClientIP();

// Vérifier doublons (même IP + même info dans les 24h)
$existing = $db->fetchOne("
    SELECT id FROM signalements 
    WHERE information_id = :id AND ip_address = :ip 
    AND date_signalement > DATE_SUB(NOW(), INTERVAL 24 HOUR)
", ['id' => $infoId, 'ip' => $ip]);

if ($existing) {
    echo json_encode(['success' => false, 'message' => 'Vous avez déjà signalé cette information récemment.']);
    exit;
}

$db->insert('signalements', [
    'information_id' => $infoId,
    'utilisateur_id' => isLoggedIn() ? $_SESSION['user_id'] : null,
    'ip_address'     => $ip,
    'raison'         => $raison,
    'description'    => $desc ?: null,
]);

// Incrémenter le compteur de signalements
$db->query("UPDATE informations SET signalements = signalements + 1 WHERE id = :id", ['id' => $infoId]);

echo json_encode(['success' => true, 'message' => 'Signalement enregistré. Merci de votre vigilance !']);
?>
