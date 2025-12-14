<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);


require_once 'config/config.php';

$auth = new Auth();
$language = new Language();
$t = function($key) use ($language) {
    return $language->getTranslation($key);
};

// Rediriger si déjà connecté
if ($auth->isAuthenticated()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Debug
    error_log("=== TENTATIVE DE CONNEXION ===");
    error_log("Username: $username");
    error_log("Password: $password");
    
    if (empty($username) || empty($password)) {
        $error = "Veuillez remplir tous les champs";
    } elseif ($auth->login($username, $password)) {
        error_log("Connexion réussie pour $username");
        header('Location: dashboard.php');
        exit();
    } else {
        $error = $t('invalid_credentials');
        error_log("Échec de connexion pour $username");
    }
}

// Debug: Vérifier si le problème est le hash du mot de passe
error_log("Pour tester: admin / admin123 devrait fonctionner");
error_log("Hash de 'admin123': " . password_hash('admin123', PASSWORD_DEFAULT));
?>
<!DOCTYPE html>
<html lang="<?php echo $language->getLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t('login'); ?> - Gestion des Étudiants</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-graduation-cap"></i> <?php echo $t('welcome'); ?></h1>
            <p><?php echo $t('login'); ?> pour accéder au système</p>
            <p style="color: #666; font-size: 14px; margin-top: 10px;">
                Test: admin / admin123
            </p>
        </div>
        
        <form method="POST" class="login-form">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> <?php echo $t('username'); ?></label>
                <input type="text" id="username" name="username" required autofocus
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> <?php echo $t('password'); ?></label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> <?php echo $t('login_button'); ?>
            </button>
        </form>
        
        <div class="language-switcher-login">
            <form action="change_language.php" method="get" class="language-form">
                <select name="lang" onchange="this.form.submit()">
                    <option value="fr" <?php echo $language->getLanguage() == 'fr' ? 'selected' : ''; ?>>
                        🇫🇷 Français
                    </option>
                    <option value="en" <?php echo $language->getLanguage() == 'en' ? 'selected' : ''; ?>>
                        🇬🇧 English
                    </option>
                </select>
            </form>
        </div>
    </div>
    
    <!-- Script pour afficher les erreurs -->
    <script>
    <?php if ($error): ?>
        console.log("Erreur PHP: <?php echo addslashes($error); ?>");
    <?php endif; ?>
    </script>
</body>
</html>
