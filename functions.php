<?php
/**
 * Fonctions utilitaires globales
 * FakeChecker RDC
 */

require_once __DIR__ . '/../config/database.php';

// Démarrer la session si pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Générer un slug unique
 */
function generateSlug($text, $table = 'informations', $field = 'slug') {
    $db = Database::getInstance();
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $text))));
    $slug = trim($slug, '-');
    
    $original = $slug;
    $counter = 1;
    
    while ($db->fetchOne("SELECT id FROM {$table} WHERE {$field} = :slug", ['slug' => $slug])) {
        $slug = $original . '-' . $counter;
        $counter++;
    }
    
    return $slug;
}

/**
 * Nettoyer et sécuriser les entrées
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Vérifier si l'utilisateur est connecté
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Obtenir l'utilisateur connecté
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = Database::getInstance();
    return $db->fetchOne(
        "SELECT * FROM utilisateurs WHERE id = :id AND statut = 'actif'",
        ['id' => $_SESSION['user_id']]
    );
}

/**
 * Vérifier le rôle de l'utilisateur
 */
function hasRole($role) {
    if (!isLoggedIn()) return false;
    return isset($_SESSION['user_role']) && (
        $_SESSION['user_role'] === $role ||
        ($_SESSION['user_role'] === 'admin') // admin a tous les droits
    );
}

/**
 * Vérifier si l'utilisateur est admin ou vérificateur
 */
function isAdmin() {
    return hasRole('admin');
}

function isVerificateur() {
    return hasRole('verificateur') || hasRole('admin');
}

/**
 * Rediriger
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Formater la date en français
 */
function formatDate($date, $format = 'd/m/Y H:i') {
    if (!$date) return 'N/A';
    $months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
    $dt = new DateTime($date);
    
    if ($format === 'relative') {
        return timeAgo($date);
    }
    
    return $dt->format($format);
}

/**
 * Temps relatif (il y a X temps)
 */
function timeAgo($date) {
    $now = new DateTime();
    $past = new DateTime($date);
    $diff = $now->diff($past);
    
    if ($diff->y > 0) return "il y a {$diff->y} an" . ($diff->y > 1 ? 's' : '');
    if ($diff->m > 0) return "il y a {$diff->m} mois";
    if ($diff->d > 0) return "il y a {$diff->d} jour" . ($diff->d > 1 ? 's' : '');
    if ($diff->h > 0) return "il y a {$diff->h} heure" . ($diff->h > 1 ? 's' : '');
    if ($diff->i > 0) return "il y a {$diff->i} minute" . ($diff->i > 1 ? 's' : '');
    return "à l'instant";
}

/**
 * Obtenir la couleur et le libellé du statut
 */
function getStatutInfo($statut) {
    $statuts = [
        'en_attente'       => ['label' => 'En attente', 'class' => 'warning', 'icon' => 'fas fa-clock', 'bg' => '#ffc107'],
        'vrai'             => ['label' => 'Vrai', 'class' => 'success', 'icon' => 'fas fa-check-circle', 'bg' => '#28a745'],
        'faux'             => ['label' => 'Faux', 'class' => 'danger', 'icon' => 'fas fa-times-circle', 'bg' => '#dc3545'],
        'trompeur'         => ['label' => 'Trompeur', 'class' => 'orange', 'icon' => 'fas fa-exclamation-circle', 'bg' => '#fd7e14'],
        'partiellement_vrai' => ['label' => 'Partiellement vrai', 'class' => 'info', 'icon' => 'fas fa-adjust', 'bg' => '#17a2b8'],
        'non_verifie'      => ['label' => 'Non vérifié', 'class' => 'secondary', 'icon' => 'fas fa-question-circle', 'bg' => '#6c757d'],
        'satire'           => ['label' => 'Satire', 'class' => 'purple', 'icon' => 'fas fa-theater-masks', 'bg' => '#6f42c1'],
    ];
    return $statuts[$statut] ?? $statuts['non_verifie'];
}

/**
 * Obtenir la couleur de gravité
 */
function getGraviteInfo($gravite) {
    $gravites = [
        'faible'   => ['label' => 'Faible', 'class' => 'success'],
        'moyen'    => ['label' => 'Moyen', 'class' => 'warning'],
        'eleve'    => ['label' => 'Élevé', 'class' => 'orange'],
        'critique' => ['label' => 'Critique', 'class' => 'danger'],
    ];
    return $gravites[$gravite] ?? $gravites['moyen'];
}

/**
 * Tronquer le texte
 */
function truncate($text, $length = 150, $suffix = '...') {
    $text = strip_tags($text);
    if (mb_strlen($text, 'UTF-8') <= $length) return $text;
    return mb_substr($text, 0, $length, 'UTF-8') . $suffix;
}

/**
 * Uploader une image
 */
function uploadImage($file, $subfolder = 'informations') {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Erreur lors de l\'upload'];
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Type de fichier non autorisé'];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'Fichier trop volumineux (max 5MB)'];
    }
    
    $uploadDir = UPLOAD_PATH . $subfolder . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_') . '_' . time() . '.' . $ext;
    $destination = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return [
            'success' => true,
            'filename' => $subfolder . '/' . $filename,
            'url' => UPLOAD_URL . $subfolder . '/' . $filename
        ];
    }
    
    return ['success' => false, 'message' => 'Erreur lors du déplacement du fichier'];
}

/**
 * Obtenir un paramètre du site
 */
function getParam($cle, $default = '') {
    $db = Database::getInstance();
    $param = $db->fetchOne("SELECT valeur FROM parametres WHERE cle = :cle", ['cle' => $cle]);
    return $param ? $param['valeur'] : $default;
}

/**
 * Incrémenter les vues d'une information
 */
function incrementVues($id) {
    $db = Database::getInstance();
    $db->query("UPDATE informations SET vues = vues + 1 WHERE id = :id", ['id' => $id]);
}

/**
 * Obtenir les statistiques globales
 */
function getStatsGlobales() {
    $db = Database::getInstance();
    return [
        'total'         => $db->count("SELECT COUNT(*) FROM informations"),
        'verifiees'     => $db->count("SELECT COUNT(*) FROM informations WHERE statut_verification != 'en_attente'"),
        'vraies'        => $db->count("SELECT COUNT(*) FROM informations WHERE statut_verification = 'vrai'"),
        'fausses'       => $db->count("SELECT COUNT(*) FROM informations WHERE statut_verification = 'faux'"),
        'trompeuses'    => $db->count("SELECT COUNT(*) FROM informations WHERE statut_verification = 'trompeur'"),
        'en_attente'    => $db->count("SELECT COUNT(*) FROM informations WHERE statut_verification = 'en_attente'"),
        'utilisateurs'  => $db->count("SELECT COUNT(*) FROM utilisateurs"),
        'total_vues'    => $db->count("SELECT SUM(vues) FROM informations"),
    ];
}

/**
 * Token CSRF
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Message flash
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Afficher le badge de statut
 */
function renderStatutBadge($statut, $size = '') {
    $info = getStatutInfo($statut);
    $sizeClass = $size ? " badge-{$size}" : "";
    return "<span class='badge badge-pill badge-statut badge-{$info['class']}{$sizeClass}'>
                <i class='{$info['icon']}'></i> {$info['label']}
            </span>";
}

/**
 * Obtenir IP du visiteur
 */
function getClientIP() {
    $headers = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($headers as $header) {
        if (!empty($_SERVER[$header])) {
            return filter_var($_SERVER[$header], FILTER_VALIDATE_IP) ?: $_SERVER['REMOTE_ADDR'];
        }
    }
    return '0.0.0.0';
}
?>
