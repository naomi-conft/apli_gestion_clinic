<?php
require_once '../../classes/RendezVous.php';
require_once '../partials/header.php';
$rdv = new RendezVous();
$rendezVous = $rdv->getAll();
?>

<h2>Liste des rendez-vous</h2>

<table border="1">
    <tr>
        <th>Patient</th>
        <th>Médecin</th>
        <th>Date</th>
    </tr>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Liste des rendez-vous</title>
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
    </head>
    <body>

        <table border="1">
        <?php foreach ($rendezVous as $r): ?>
            <tr>
                <td><?= $r['patient_nom'] ?> <?= $r['patient_prenom'] ?></td>
                <td><?= $r['medecin_nom'] ?> <?= $r['medecin_prenom'] ?></td>
                <td><?= $r['date_rdv'] ?></td>
            </tr>
        <?php endforeach; ?>
        </table>
    </body>
</html>
