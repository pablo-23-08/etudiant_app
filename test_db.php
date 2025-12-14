<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=gestion_etudiants', 'hasina', '123456');
    echo "Connexion à la base OK<br>";
    
    $result = $pdo->query("SELECT COUNT(*) FROM users");
    echo "Nombre d'utilisateurs: " . $result->fetchColumn() . "<br>";
    
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage();
}
