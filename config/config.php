<?php
// Configuration de l'application
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_etudiants');
define('DB_USER', 'root');
define('DB_PASS', 'h');

// Configuration des chemins
define('BASE_URL', 'http://localhost:8000/');
define('APP_ROOT', dirname(__DIR__));

// Configuration de la session
// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fonction pour charger les classes
function loadClass($className) {
    $classFile = APP_ROOT . '/classes/' . $className . '.php';
    if (file_exists($classFile)) {
        require_once $classFile;
    } else {
        die("Classe $className non trouvée dans $classFile");
    }
}

// Charger les classes nécessaires
require_once APP_ROOT . '/config/Database.php';
loadClass('Session');
loadClass('Auth');
loadClass('Student');
loadClass('User');
loadClass('Language');

$language = new Language();

// Définir la langue
$lang = $language->getLanguage();

