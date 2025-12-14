<?php
require_once 'config/config.php';
require_once 'classes/Auth.php';
require_once 'classes/Student.php';

$auth = new Auth();
$auth->requireAuth();

$studentManager = new Student();
$id = $_GET['id'] ?? 0;

if ($studentManager->delete($id)) {
    $_SESSION['message'] = "Étudiant supprimé avec succès";
    $_SESSION['message_type'] = 'success';
} else {
    $_SESSION['message'] = "Erreur lors de la suppression de l'étudiant";
    $_SESSION['message_type'] = 'error';
}

header('Location: students.php');
exit();
