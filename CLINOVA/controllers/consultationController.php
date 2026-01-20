<?php
require_once '../classes/Consultation.php';

$consultation = new Consultation();

// AJOUT
if (isset($_POST['add_consultation'])) {
    $consultation->add($_POST);
    header('Location: ../views/consultation/list.php');
    exit;
}
