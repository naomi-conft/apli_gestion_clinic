<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../classes/Ordonnance.php';

$ordonnance = new Ordonnance();

if (isset($_POST['add_ordonnance'])) {

    if (
        empty($_POST['consultation_id']) ||
        empty($_POST['medicaments'])
    ) {
        die('Tous les champs obligatoires doivent être remplis');
    }

    $success = $ordonnance->add($_POST);
    if ($success) {
        die('L\'ordonnance a été ajoutée avec succès');
    }

    if (!$success) {
        die('⚠️ Une ordonnance existe déjà pour cette consultation');
    }

    header('Location: ../views/ordonnance/list.php');
    exit;
}
