<?php
// Script pour déboguer et réinitialiser les mots de passe

echo "<h1>Débogage des mots de passe</h1>";

// Test de hash
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h3>Test de hashage:</h3>";
echo "Mot de passe: $password<br>";
echo "Hash généré: $hash<br>";
echo "<br>";

// Vérifier si la base de données existe
try {
    $pdo = new PDO('mysql:host=localhost;dbname=gestion_etudiants', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h3>Contenu de la table users:</h3>";
    $stmt = $pdo->query("SELECT id, username, password, email FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($users)) {
        echo "Aucun utilisateur trouvé dans la base.<br>";
        
        // Créer un utilisateur
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
        $stmt->execute(['admin', $hash, 'admin@example.com']);
        echo "Utilisateur 'admin' créé avec le mot de passe 'admin123'.<br>";
    } else {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Username</th><th>Password (hash)</th><th>Email</th><th>Test admin123</th></tr>";
        
        foreach ($users as $user) {
            $test = password_verify('admin123', $user['password']) ? '✅ OK' : '❌ ÉCHEC';
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>{$user['username']}</td>";
            echo "<td style='font-size:10px;'>{$user['password']}</td>";
            echo "<td>{$user['email']}</td>";
            echo "<td>$test</td>";
            echo "</tr>";
            
            // Si le mot de passe ne correspond pas, proposer de le mettre à jour
            if (!$test && isset($_GET['reset']) && $_GET['reset'] == 'yes') {
                $newHash = password_hash('admin123', PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $updateStmt->execute([$newHash, $user['id']]);
                echo "<tr><td colspan='5' style='color:green;'>Mot de passe mis à jour pour {$user['username']}</td></tr>";
            }
        }
        echo "</table>";
        
        echo "<br><a href='?reset=yes'>Réinitialiser tous les mots de passe à 'admin123'</a>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Erreur de connexion à la base de données: " . $e->getMessage() . "</div>";
    echo "<div>Assurez-vous que la base 'gestion_etudiants' existe.</div>";
}

// Test de la fonction password_verify
echo "<h3>Test de vérification:</h3>";
$testPassword = 'admin123';
$testHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$result = password_verify($testPassword, $testHash);
echo "password_verify('admin123', '...hache...') = " . ($result ? 'TRUE' : 'FALSE');
?>

<h3>Instructions:</h3>
<ol>
    <li>Exécutez le script SQL fourni pour créer la base de données</li>
    <li>Essayez de vous connecter avec admin / admin123</li>
    <li>Si ça ne marche pas, utilisez ce script pour réinitialiser</li>
</ol>
