<?php
ob_start();
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: ../views/auth/login.php');
    exit;
}

require_once '../classes/Consultation.php';

if (isset($_POST['add_consultation'])) {

    $consultation = new Consultation();
    $rendezVousId = $_POST['rendez_vous_id'];

    if ($consultation->existsForRdv($rendezVousId)) {
        die("Ce rendez-vous a déjà été traité.");
    }

    $consultationId = $consultation->add([
        'rendez_vous_id' => $rendezVousId,
        'symptomes'      => $_POST['symptomes'],
        'diagnostic'     => $_POST['diagnostic'],
        'traitement'     => $_POST['traitement']
    ]);

    $consultation->terminer($rendezVousId);

    header("Location: /CLINOVA/views/ordonnances/add.php?consultation_id=".$consultationId);
    exit;
}

ob_end_flush();
