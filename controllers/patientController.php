<?php
require_once '../classes/Patient.php';

$patient = new Patient();

// AJOUT
if (isset($_POST['add_patient'])) {
    $patient->add($_POST);
    header('Location: ../views/patient/list.php');
    exit;
}

// SUPPRESSION
if (isset($_GET['delete'])) {
    $patient->delete($_GET['delete']);
    header('Location: ../views/patient/list.php');
    exit;
}

// UPDATE ✅
if (isset($_POST['update_patient'])) {

    if (!isset($_POST['id'])) {
        die('ID patient manquant');
    }

    $patient->update($_POST['id'], $_POST);
    header('Location: ../views/patient/list.php');
    exit;
}
