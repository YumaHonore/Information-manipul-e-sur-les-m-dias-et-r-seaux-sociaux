<?php
/**
 * API Soumission d'information - FakeChecker RDC
 */
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$db = Database::getInstance();

// Récupérer les données
$titre      = sanitize($_POST['titre'] ?? '');
$contenu    = sanitize($_POST['contenu'] ?? '');
$url_source = filter_input(INPUT_POST, 'url_source', FILTER_SANITIZE_URL);
$reseau     = sanitize($_POST['reseau_social'] ?? 'Autre');
$cat_id     = (int)($_POST['categorie_id'] ?? 0);
$province   = sanitize($_POST['province_rdc'] ?? '');
$langue     = sanitize($_POST['langue'] ?? 'fr');
$image_url  = filter_input(INPUT_POST, 'image_url', FILTER_SANITIZE_URL);
$date_pub   = sanitize($_POST['date_publication_originale'] ?? '');

// Validations
if (empty($titre)) {
    echo json_encode(['success' => false, 'message' => 'Le titre est requis']);
    exit;
}
if (strlen($titre) < 10) {
    echo json_encode(['success' => false, 'message' => 'Le titre doit contenir au moins 10 caractères']);
    exit;
}
if (empty($contenu)) {
    echo json_encode(['success' => false, 'message' => 'La description est requise']);
    exit;
}
if (strlen($contenu) < 20) {
    echo json_encode(['success' => false, 'message' => 'La description doit contenir au moins 20 caractères']);
    exit;
}

// Générer le slug
$slug = generateSlug($titre);

// Gérer l'upload d'image
$imageLocale = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadResult = uploadImage($_FILES['image'], 'informations');
    if ($uploadResult['success']) {
        $imageLocale = $uploadResult['filename'];
    }
}

// Insérer l'information
$data = [
    'titre'                    => $titre,
    'contenu'                  => $contenu,
    'url_source'               => $url_source ?: null,
    'image_url'                => $image_url ?: null,
    'image_locale'             => $imageLocale,
    'auteur_soumission'        => isLoggedIn() ? $_SESSION['user_id'] : null,
    'categorie_id'             => $cat_id ?: null,
    'statut_verification'      => 'en_attente',
    'reseau_social'            => $reseau,
    'province_rdc'             => $province ?: null,
    'langue'                   => $langue,
    'date_publication_originale' => $date_pub ?: null,
    'slug'                     => $slug,
    'niveau_gravite'           => 'moyen',
];

try {
    $id = $db->insert('informations', $data);
    
    echo json_encode([
        'success' => true,
        'id'      => $id,
        'slug'    => $slug,
        'message' => 'Votre soumission a bien été reçue ! Notre équipe va l\'analyser dans les prochaines 24-72 heures. Merci de contribuer à la lutte contre la désinformation en RDC.'
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la soumission. Veuillez réessayer.']);
}
?>
