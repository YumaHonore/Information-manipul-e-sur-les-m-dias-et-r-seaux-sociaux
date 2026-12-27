<?php
/**
 * API Authentification - FakeChecker RDC
 */
require_once __DIR__ . '/../includes/auth.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

$auth = new Auth();

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            break;
        }
        $email    = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['mot_de_passe'] ?? '';
        
        if (!$email || !$password) {
            echo json_encode(['success' => false, 'message' => 'Email et mot de passe requis']);
            break;
        }
        
        $result = $auth->login($email, $password);
        if ($result['success']) {
            $result['redirect'] = SITE_URL;
            if (isAdmin() || isVerificateur()) $result['redirect'] = SITE_URL . '/admin/';
        }
        echo json_encode($result);
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            break;
        }
        
        $data = [
            'nom'           => $_POST['nom'] ?? '',
            'prenom'        => $_POST['prenom'] ?? '',
            'email'         => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            'mot_de_passe'  => $_POST['mot_de_passe'] ?? '',
            'telephone'     => $_POST['telephone'] ?? '',
            'ville'         => $_POST['ville'] ?? '',
            'province'      => $_POST['province'] ?? '',
        ];
        
        if (!$data['nom'] || !$data['prenom'] || !$data['email'] || !$data['mot_de_passe']) {
            echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis']);
            break;
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Adresse email invalide']);
            break;
        }
        
        if (strlen($data['mot_de_passe']) < 8) {
            echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 8 caractères']);
            break;
        }
        
        $result = $auth->register($data);
        if ($result['success']) {
            // Connexion auto après inscription
            $auth->login($data['email'], $data['mot_de_passe']);
            $result['redirect'] = SITE_URL;
        }
        echo json_encode($result);
        break;

    case 'logout':
        $result = $auth->logout();
        header('Location: ' . SITE_URL);
        exit();
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action invalide']);
}
?>
