<?php
require_once '../../classes/Paiement.php';
$facture_id = $_GET['facture_id'];
?>

<h2>Paiement</h2>

<form method="POST" action="../../controllers/paiementController.php">

    <input type="hidden" name="facture_id" value="<?= $facture_id ?>">

    <label>Montant payé</label><br>
    <input type="number" step="0.01" name="montant" required><br><br>

    <label>Mode de paiement</label><br>
    <select name="mode">
        <option>Cash</option>
        <option>Mixx by Yas</option>
         <option>Flooz</option>
        <option>Carte</option>
    </select><br><br>

    <button type="submit" name="payer">Valider paiement</button>
</form>
