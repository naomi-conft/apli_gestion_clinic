<?php
require_once '../classes/RendezVous.php';

$rendezVous = new RendezVous();

if (isset($_POST['add_rdv'])) {
    $rendezVous->add(
        $_POST['patient_id'],
        $_POST['medecin_id'],
        $_POST['date_rdv']
    );
    header('Location: ../views/rendez_vous/list.php');
}
