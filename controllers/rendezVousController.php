<?php
session_start();

require_once __DIR__ . '/../classes/RendezVous.php';

$rendezVous = new RendezVous();

/* ============================
   AJOUT RDV (SECRETAIRE)
============================ */

if (isset($_POST['add_rdv'])) {

    if (empty($_POST['patient_id']) || empty($_POST['medecin_id']) || empty($_POST['date_rdv'])) {
        die('Tous les champs sont obligatoires');
    }

    $rendezVous->add(
        $_POST['patient_id'],
        $_POST['medecin_id'],
        $_POST['date_rdv']
    );

    header('Location: ../views/rendez_vous/list.php');
    exit;
}

/* ============================
   TERMINER RDV (MEDECIN)
============================ */

if (isset($_GET['action']) && $_GET['action'] === 'terminer' && isset($_GET['id'])) {

    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
        die('Accès refusé');
    }

    $rendezVous->markAsDone($_GET['id']);

    header('Location: ../views/medecin/dashboard.php');
    exit;
}
