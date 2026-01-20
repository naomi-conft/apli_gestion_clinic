<?php
require_once '../classes/Ordonnance.php';

$ordonnance = new Ordonnance();

if (isset($_POST['add_ordonnance'])) {
    $ordonnance->add(
        $_POST['consultation_id'],
        $_POST['medicaments'],
        $_POST['recommandations']
    );
    header('Location: ../views/ordonnance/list.php');
}
