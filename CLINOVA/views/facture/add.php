<?php
require_once '../../classes/Facture.php';
$facture = new Facture();
$consultations = $facture->getConsultations();
?>

<h2>Nouvelle facture</h2>

<form method="POST" action="../../controllers/factureController.php">

    <label>Consultation</label><br>
    <select name="consultation_id" required>
        <?php foreach ($consultations as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= $c['nom'] ?> <?= $c['prenom'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Montant</label><br>
    <input type="number" step="0.01" name="montant" required><br><br>

    <button type="submit" name="add_facture">Créer facture</button>
</form>
