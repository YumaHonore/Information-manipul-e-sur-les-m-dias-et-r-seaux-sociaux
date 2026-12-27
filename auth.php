<?php
/**
 * Authentification - FakeChecker RDC
 */
require_once __DIR__ . '/functions.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Connexion utilisateur
     */
    public function login($email, $password) {
        $user = $this->db->fetchOne(
            "SELECT * FROM utilisateurs WHERE email = :email",
            ['email' => $email]
        );

        if (!$user) {
            return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
        }

        if ($user['statut'] === 'banni') {
            return ['success' => false, 'message' => 'Votre compte a été banni'];
        }

        if ($user['statut'] === 'suspendu') {
            return ['success' => false, 'message' => 'Votre compte est suspendu'];
        }

        if (!password_verify($password, $user['mot_de_passe'])) {
            return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
        }

        // Mettre à jour la dernière connexion
        $this->db->query(
            "UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = :id",
            ['id' => $user['id']]
        );

        // Créer la session
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_nom']   = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_role']  = $user['role'];
        $_SESSION['user_avatar'] = $user['avatar'];

        return ['success' => true, 'user' => $user, 'message' => 'Connexion réussie'];
    }

    /**
     * Inscription
     */
    public function register($data) {
        // Vérifier si l'email existe déjà
        $existing = $this->db->fetchOne(
            "SELECT id FROM utilisateurs WHERE email = :email",
            ['email' => $data['email']]
        );

        if ($existing) {
            return ['success' => false, 'message' => 'Cet email est déjà utilisé'];
        }

        $hashedPassword = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => 12]);
        $token = bin2hex(random_bytes(32));

        $userId = $this->db->insert('utilisateurs', [
            'nom'                 => sanitize($data['nom']),
            'prenom'              => sanitize($data['prenom']),
            'email'               => sanitize($data['email']),
            'mot_de_passe'        => $hashedPassword,
            'ville'               => sanitize($data['ville'] ?? ''),
            'province'            => sanitize($data['province'] ?? ''),
            'telephone'           => sanitize($data['telephone'] ?? ''),
            'token_verification'  => $token,
            'email_verifie'       => 1, // Pour simplifier, on valide auto
            'statut'              => 'actif',
        ]);

        return ['success' => true, 'user_id' => $userId, 'message' => 'Inscription réussie'];
    }

    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        session_start();
        return ['success' => true, 'message' => 'Déconnexion réussie'];
    }

    /**
     * Vérifier les permissions admin
     */
    public function requireAdmin() {
        if (!isLoggedIn() || !isAdmin()) {
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
                exit();
            }
            setFlash('error', 'Vous devez être administrateur pour accéder à cette page');
            redirect(SITE_URL . '/pages/login.php');
        }
    }

    /**
     * Vérifier les permissions vérificateur
     */
    public function requireVerificateur() {
        if (!isLoggedIn() || !isVerificateur()) {
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
                exit();
            }
            setFlash('error', 'Accès réservé aux vérificateurs');
            redirect(SITE_URL . '/pages/login.php');
        }
    }

    /**
     * Vérifier connexion simple
     */
    public function requireLogin() {
        if (!isLoggedIn()) {
            setFlash('error', 'Vous devez être connecté');
            redirect(SITE_URL . '/pages/login.php');
        }
    }
}
?>
