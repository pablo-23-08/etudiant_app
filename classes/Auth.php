<?php
class Auth {
    private $db;
    private $session;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->session = new Session();
    }
    
    public function login($username, $password) {
        error_log("Tentative de connexion pour: $username");
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        
        if (!$user) {
            error_log("Utilisateur $username non trouvé");
            return false;
        }
        
        error_log("Utilisateur trouvé: " . print_r($user, true));
        error_log("Mot de passe fourni: $password");
        error_log("Mot de passe hashé en DB: " . $user['password']);
        
        // Vérifier le mot de passe
        if (password_verify($password, $user['password'])) {
            error_log("Mot de passe VÉRIFIÉ pour $username");
            $this->session->login($user);
            return true;
        } else {
            error_log("Mot de passe INVALIDE pour $username");
            
            // Debug: Vérifier si c'est un problème de hash
            $testHash = password_hash($password, PASSWORD_DEFAULT);
            error_log("Hash du mot de passe fourni: $testHash");
            
            // Si vous voulez réinitialiser le mot de passe
            if ($password === 'admin123') {
                error_log("Essayez de mettre à jour le mot de passe dans la base avec:");
                error_log(password_hash($password, PASSWORD_DEFAULT));
            }
            
            return false;
        }
    }
    
    public function logout() {
        $this->session->logout();
    }
    
    public function isAuthenticated() {
        return $this->session->isLoggedIn();
    }
    
    public function requireAuth() {
        if (!$this->isAuthenticated()) {
            header('Location: login.php');
            exit();
        }
    }
    
    public function getCurrentUser() {
        if ($this->isAuthenticated()) {
            return [
                'id' => $this->session->get('user_id'),
                'username' => $this->session->get('username'),
                'email' => $this->session->get('email')
            ];
        }
        return null;
    }
}
