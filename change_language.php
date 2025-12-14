<?php
require_once 'config/config.php';
require_once 'classes/Language.php';

$language = new Language();

$lang = $_GET['lang'] ?? 'fr';
$language->setLanguage($lang);

// Rediriger vers la page précédente
$referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $referer");
exit();
