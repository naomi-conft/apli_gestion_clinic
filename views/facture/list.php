<?php
require_once '../../classes/Facture.php';
require_once '../partials/header2.php';
$facture = new Facture();
$factures = $facture->getAll();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Listes des factures</title>
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
    </head>
    <body>

        <h2>Factures</h2>

        <table border="1">
            <tr>
                <th>Patient</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>

            <?php foreach ($factures as $f): ?>
                <tr>
                    <td><?= $f['nom'] ?> <?= $f['prenom'] ?></td>
                    <td><?= $f['montant'] ?></td>
                    <td><?= $f['statut'] ?></td>
                    <td>
                        <?php if ($f['statut'] == 'non_paye'): ?>
                            <a href="../paiement/add.php?facture_id=<?= $f['id'] ?>">Payer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </body>
</html>
