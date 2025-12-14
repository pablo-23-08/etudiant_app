<?php
require_once __DIR__ . '/../config/Database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Récupère un utilisateur par son ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id, username, email, created_at FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Récupère un utilisateur par son nom d'utilisateur
     */
    public function getByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }
    
    /**
     * Récupère un utilisateur par son email
     */
    public function getByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    /**
     * Crée un nouvel utilisateur
     */
    public function create($data) {
        $sql = "INSERT INTO users (username, password, email) VALUES (:username, :password, :email)";
        
        // Hash du mot de passe
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Met à jour un utilisateur
     */
    public function update($id, $data) {
        // Ne pas permettre la mise à jour de l'ID
        if (isset($data['id'])) {
            unset($data['id']);
        }
        
        // Si un mot de passe est fourni, le hasher
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            // Ne pas mettre à jour le mot de passe s'il n'est pas fourni
            unset($data['password']);
        }
        
        // Construire la requête dynamiquement
        $setClause = [];
        foreach ($data as $key => $value) {
            $setClause[] = "$key = :$key";
        }
        
        $data['id'] = $id;
        $sql = "UPDATE users SET " . implode(', ', $setClause) . " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Supprime un utilisateur
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Récupère tous les utilisateurs (avec pagination optionnelle)
     */
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT id, username, email, created_at FROM users ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $stmt = $this->db->query($sql);
        }
        
        return $stmt->fetchAll();
    }
    
    /**
     * Vérifie si un nom d'utilisateur existe déjà
     */
    public function usernameExists($username, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM users WHERE username = :username";
        $params = ['username' => $username];
        
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Vérifie si un email existe déjà
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
        $params = ['email' => $email];
        
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Vérifie les identifiants de connexion
     */
    public function verifyCredentials($username, $password) {
        $user = $this->getByUsername($username);
        
        if ($user && password_verify($password, $user['password'])) {
            // Retourner les infos utilisateur sans le mot de passe
            unset($user['password']);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Change le mot de passe d'un utilisateur
     */
    public function changePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute([
            'password' => $hashedPassword,
            'id' => $userId
        ]);
    }
    
    /**
     * Compte le nombre total d'utilisateurs
     */
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM users");
        return $stmt->fetchColumn();
    }
    
    /**
     * Recherche des utilisateurs par terme
     */
    public function search($term, $limit = null, $offset = 0) {
        $sql = "SELECT id, username, email, created_at FROM users 
                WHERE username LIKE :term OR email LIKE :term 
                ORDER BY created_at DESC";
        
        $params = ['term' => "%$term%"];
        
        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $params['limit'] = (int)$limit;
            $params['offset'] = (int)$offset;
        }
        
        $stmt = $this->db->prepare($sql);
        
        if ($limit !== null) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }
        
        $stmt->bindValue(':term', "%$term%", PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Valide les données utilisateur avant insertion/mise à jour
     */
    public function validate($data, $isUpdate = false, $userId = null) {
        $errors = [];
        
        // Validation du nom d'utilisateur
        if (!$isUpdate || isset($data['username'])) {
            $username = $data['username'] ?? '';
            
            if (empty($username)) {
                $errors['username'] = "Le nom d'utilisateur est obligatoire";
            } elseif (strlen($username) < 3) {
                $errors['username'] = "Le nom d'utilisateur doit contenir au moins 3 caractères";
            } elseif (strlen($username) > 50) {
                $errors['username'] = "Le nom d'utilisateur ne peut pas dépasser 50 caractères";
            } elseif ($this->usernameExists($username, $userId)) {
                $errors['username'] = "Ce nom d'utilisateur est déjà utilisé";
            }
        }
        
        // Validation de l'email
        if (!$isUpdate || isset($data['email'])) {
            $email = $data['email'] ?? '';
            
            if (empty($email)) {
                $errors['email'] = "L'email est obligatoire";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Format d'email invalide";
            } elseif ($this->emailExists($email, $userId)) {
                $errors['email'] = "Cet email est déjà utilisé";
            }
        }
        
        // Validation du mot de passe (seulement pour la création ou si fourni)
        if (!$isUpdate || isset($data['password'])) {
            $password = $data['password'] ?? '';
            
            if (!$isUpdate && empty($password)) {
                $errors['password'] = "Le mot de passe est obligatoire";
            } elseif (!empty($password) && strlen($password) < 6) {
                $errors['password'] = "Le mot de passe doit contenir au moins 6 caractères";
            }
        }
        
        return [
            'isValid' => empty($errors),
            'errors' => $errors
        ];
    }
}
