<?php
require_once 'config/config.php';
require_once 'classes/Auth.php';

$auth = new Auth();

if ($auth->isAuthenticated()) {
    header('Location: dashboard.php');
    exit();
} else {
    header('Location: login.php');
    exit();
}
