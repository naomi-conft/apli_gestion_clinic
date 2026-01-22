<?php
session_start();
require_once '../classes/Consultation.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: ../views/auth/login.php');
    exit;
}

if (isset($_POST['submit'])) {
    $consultation = new Consultation();

    $data = [
        'rendez_vous_id' => $_POST['rendez_vous_id'],
        'symptomes' => $_POST['symptomes'],
        'diagnostic' => $_POST['diagnostic'],
        'traitement' => $_POST['traitement']
    ];

    $consultation->add($data);
    $consultation->terminerRendezVous($_POST['rendez_vous_id']);

    header('Location: ../views/dashboard_medecin.php');
    exit;
}
?>