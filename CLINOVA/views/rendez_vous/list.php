<?php
require_once '../../classes/RendezVous.php';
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

    <?php foreach ($rendezVous as $r): ?>
        <tr>
            <td><?= $r['patient_nom'] ?> <?= $r['patient_prenom'] ?></td>
            <td><?= $r['medecin_nom'] ?> <?= $r['medecin_prenom'] ?></td>
            <td><?= $r['date_rdv'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
