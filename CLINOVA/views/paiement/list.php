<?php
require_once '../../classes/Paiement.php';
$paiement = new Paiement();
$paiements = $paiement->getAll();
?>

<h2>Paiements</h2>

<table border="1">
    <tr>
        <th>Facture</th>
        <th>Montant</th>
        <th>Mode</th>
        <th>Date</th>
    </tr>

    <?php foreach ($paiements as $p): ?>
        <tr>
            <td><?= $p['id_facture'] ?></td>
            <td><?= $p['montant_paye'] ?></td>
            <td><?= $p['mode_paiement'] ?></td>
            <td><?= $p['date_paiement'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
