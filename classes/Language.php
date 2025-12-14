<?php
class Language {
    private $availableLanguages = ['fr', 'en'];
    private $defaultLanguage = 'fr';
    
    public function __construct() {
        $this->setLanguageFromCookie();
    }
    
    public function setLanguage($lang) {
        if (in_array($lang, $this->availableLanguages)) {
            setcookie('lang', $lang, time() + (86400 * 30), "/"); // 30 jours
            $_COOKIE['lang'] = $lang;
            return true;
        }
        return false;
    }
    
    public function getLanguage() {
        return $_COOKIE['lang'] ?? $this->defaultLanguage;
    }
    
    public function getAvailableLanguages() {
        return $this->availableLanguages;
    }
    
    private function setLanguageFromCookie() {
        if (isset($_POST['lang'])) {
            $this->setLanguage($_GET['lang']);
        } elseif (!isset($_COOKIE['lang'])) {
            $this->setLanguage($this->defaultLanguage);
        }
    }
    
    public function getTranslation($key) {
        $langFile = __DIR__ . "/../lang/{$this->getLanguage()}.php";
        
        if (file_exists($langFile)) {
            $translations = require($langFile);
            return $translations[$key] ?? $key;
        }
        
        return $key;
    }
}
