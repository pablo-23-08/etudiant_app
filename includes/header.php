<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Auth.php';

$auth = new Auth();
$language = new Language();
$t = function($key) use ($language) {
    return $language->getTranslation($key);
};
?>
<!DOCTYPE html>
<html lang="<?php echo $language->getLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-brand">
                <h1><i class="fas fa-graduation-cap"></i> <?php echo $t('dashboard'); ?></h1>
            </div>
            
            <?php if ($auth->isAuthenticated()): ?>
            <div class="nav-menu">
                <a href="dashboard.php"><i class="fas fa-home"></i> <?php echo $t('dashboard'); ?></a>
                <a href="students.php"><i class="fas fa-users"></i> <?php echo $t('students'); ?></a>
                <a href="add_student.php"><i class="fas fa-user-plus"></i> <?php echo $t('add_student'); ?></a>
            </div>
            <?php endif; ?>
            
            <div class="nav-actions">
                <div class="language-switcher">
                    <form action="change_language.php" method="get" class="language-form">
                        <select name="lang" onchange="this.form.submit()">
                            <option value="fr" <?php echo $language->getLanguage() == 'fr' ? 'selected' : ''; ?>>
                                🇫🇷 <?php echo $t('french'); ?>
                            </option>
                            <option value="en" <?php echo $language->getLanguage() == 'en' ? 'selected' : ''; ?>>
                                🇬🇧 <?php echo $t('english'); ?>
                            </option>
                        </select>
                    </form>
                </div>
                
                <?php if ($auth->isAuthenticated()): ?>
                    <span class="user-info">
                        <i class="fas fa-user"></i> <?php echo $_SESSION['username']; ?>
                    </span>
                    <a href="logout.php" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> <?php echo $t('logout'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    
    <main class="container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'success'; ?>">
                <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>
