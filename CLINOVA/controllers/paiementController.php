<?php
require_once '../classes/Paiement.php';

$paiement = new Paiement();

if (isset($_POST['payer'])) {
    $paiement->add(
        $_POST['facture_id'],
        $_POST['montant'],
        $_POST['mode']
    );
    header('Location: ../views/paiement/list.php');
}
