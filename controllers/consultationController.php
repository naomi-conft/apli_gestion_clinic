<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../classes/Consultation.php';

$consultation = new Consultation();

if (isset($_POST['add_consultation'])) {

    if (
        empty($_POST['rendez_vous_id']) ||
        empty($_POST['symptomes']) ||
        empty($_POST['diagnostic']) ||
        empty($_POST['traitement'])
    ) {
        die('Tous les champs sont obligatoires');
    }

    $success = $consultation->add($_POST);

    if (!$success) {
        die('⚠️ Une consultation existe déjà pour ce rendez-vous');
    }

    header('Location: ../views/medecin/dashboard.php');
    exit;
}
