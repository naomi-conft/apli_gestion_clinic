<?php
require_once '../classes/Medecin.php';

$medecin = new Medecin();

// AJOUT
if (isset($_POST['add_medecin'])) {
    $medecin->add($_POST);
    header('Location: ../views/medecin/list.php');
    exit;
}

// UPDATE
if (isset($_POST['update_medecin'])) {
    $medecin->update($_POST['id'], $_POST);
    header('Location: ../views/medecin/list.php');
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $medecin->delete($_GET['delete']);
    header('Location: ../views/medecin/list.php');
    exit;
}
