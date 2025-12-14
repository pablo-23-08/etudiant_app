<?php
$password = 'admin123';
$correctHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

if (password_verify($password, $correctHash)) {
    echo "Le hash est correct!";
} else {
    echo "Le hash ne correspond pas.";
    
    // Générer un nouveau hash
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    echo "Nouveau hash: $newHash";
}
