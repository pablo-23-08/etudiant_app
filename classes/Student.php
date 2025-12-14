<?php
require_once __DIR__ . '/../config/Database.php';

class Student {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM students ORDER BY id ASC");
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO students (first_name, last_name, email, phone, birth_date, address) 
                VALUES (:first_name, :last_name, :email, :phone, :birth_date, :address)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function update($id, $data) {
        $data['id'] = $id;
        $sql = "UPDATE students SET 
                first_name = :first_name,
                last_name = :last_name,
                email = :email,
                phone = :phone,
                birth_date = :birth_date,
                address = :address
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    public function search($term) {
        $stmt = $this->db->prepare("
            SELECT * FROM students 
            WHERE first_name LIKE :term 
            OR last_name LIKE :term 
            OR email LIKE :term
            ORDER BY created_at DESC
        ");
        $stmt->execute(['term' => "%$term%"]);
        return $stmt->fetchAll();
    }
}
