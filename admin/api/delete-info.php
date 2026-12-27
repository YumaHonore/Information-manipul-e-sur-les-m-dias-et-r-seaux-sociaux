<?php
require_once __DIR__ . '/../../includes/auth.php';
header('Content-Type: application/json');
$auth = new Auth();
if (!isAdmin()) { echo json_encode(['success'=>false,'message'=>'Non autorisé']); exit; }

$input = json_decode(file_get_contents('php://input'), true);
$id = (int)($input['id'] ?? 0);
if (!$id) { echo json_encode(['success'=>false,'message'=>'ID requis']); exit; }

$db = Database::getInstance();
$db->delete('informations', 'id = :id', ['id'=>$id]);
echo json_encode(['success'=>true,'message'=>'Supprimé']);
?>
