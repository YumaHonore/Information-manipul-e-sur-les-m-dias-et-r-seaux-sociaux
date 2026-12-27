<?php
require_once __DIR__ . '/../../includes/auth.php';
header('Content-Type: application/json');
if (!isVerificateur()) { echo json_encode(['success'=>false,'message'=>'Non autorisé']); exit; }

$input    = json_decode(file_get_contents('php://input'), true);
$id       = (int)($input['id'] ?? 0);
$featured = $input['featured'] ? 1 : 0;
if (!$id) { echo json_encode(['success'=>false,'message'=>'ID requis']); exit; }

$db = Database::getInstance();
$db->query("UPDATE informations SET featured = :f WHERE id = :id", ['f'=>$featured,'id'=>$id]);
echo json_encode(['success'=>true]);
?>
