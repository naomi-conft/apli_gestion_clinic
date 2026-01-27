<?php
require_once '../../classes/Paiement.php';
require_once '../partials/header2.php';
$paiement = new Paiement();
$paiements = $paiement->getAll();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Liste des paiements</title>
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
    </head>
    <body>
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
                    <td><?= $p['facture_id'] ?></td>
                    <td><?= $p['montant_paye'] ?></td>
                    <td><?= $p['mode_paiement'] ?></td>
                    <td><?= $p['date_paiement'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </body>
</html>
