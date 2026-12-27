<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$q     = sanitize($_GET['q'] ?? '');
$limit = min(20, (int)($_GET['limit'] ?? 10));

if (strlen($q) < 2) {
    echo json_encode(['results' => [], 'total' => 0]);
    exit;
}

$db = Database::getInstance();

$results = $db->fetchAll("
    SELECT i.titre, i.slug, i.statut_verification, i.vues, i.date_soumission,
           c.nom as categorie_nom
    FROM informations i
    LEFT JOIN categories c ON i.categorie_id = c.id
    WHERE i.titre LIKE :q OR i.contenu LIKE :q
    ORDER BY i.vues DESC
    LIMIT :limit
", ['q' => '%' . $q . '%', 'limit' => $limit]);

// Ajouter le libellé du statut
foreach ($results as &$r) {
    $s = getStatutInfo($r['statut_verification']);
    $r['statut_label'] = $s['label'];
    $r['statut_class'] = $s['class'];
}

$total = $db->count("SELECT COUNT(*) FROM informations WHERE titre LIKE :q OR contenu LIKE :q", ['q' => '%' . $q . '%']);

echo json_encode(['results' => $results, 'total' => $total, 'query' => $q]);
?>
