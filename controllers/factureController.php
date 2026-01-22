<?php
require_once '../classes/Facture.php';

$facture = new Facture();

if (isset($_POST['add_facture'])) {
    $facture->add($_POST['consultation_id'], $_POST['montant']);
    header('Location: ../views/facture/list.php');
}
