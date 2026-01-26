<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: /CLINOVA/views/auth/login.php');
    exit;
}

require_once __DIR__ . '/../classes/Consultation.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_consultation'])) {

    if (
        empty($_POST['rendez_vous_id']) ||
        empty($_POST['symptomes']) ||
        empty($_POST['diagnostic']) ||
        empty($_POST['traitement'])
    ) {
        die('Tous les champs sont obligatoires');
    }

    $consultation = new Consultation();
    $rendezVousId = $_POST['rendez_vous_id'];

    // 🔒 Sécurité : empêcher double consultation
    if ($consultation->existsForRdv($rendezVousId)) {
        die('Rendez-vous déjà traité');
    }

    // 1️⃣ Créer la consultation
    $consultationId = $consultation->add([
        'rendez_vous_id' => $rendezVousId,
        'symptomes'      => $_POST['symptomes'],
        'diagnostic'     => $_POST['diagnostic'],
        'traitement'     => $_POST['traitement']
    ]);

    // 2️⃣ Terminer le rendez-vous
    $consultation->terminer($rendezVousId);

    // 3️⃣ Redirection vers ordonnance
    header(
        'Location: /CLINOVA/views/ordonnance/add.php?consultation_id=' . $consultationId
    );
    exit;
}

die('Accès invalide');
