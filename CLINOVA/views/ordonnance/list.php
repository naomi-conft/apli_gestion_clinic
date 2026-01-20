<?php
require_once '../../classes/Ordonnance.php';
$ordonnance = new Ordonnance();
$ordonnances = $ordonnance->getAll();
?>

<h2>Liste des ordonnances</h2>

<table border="1">
    <tr>
        <th>Patient</th>
        <th>Médicaments</th>
        <th>Recommandations</th>
    </tr>

    <?php foreach ($ordonnances as $o): ?>
        <tr>
            <td><?= $o['nom'] ?> <?= $o['prenom'] ?></td>
            <td><?= nl2br($o['medicaments']) ?></td>
            <td><?= nl2br($o['recommandations']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
