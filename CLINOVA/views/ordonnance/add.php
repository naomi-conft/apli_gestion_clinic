<?php
require_once '../../classes/Ordonnance.php';
$ordonnance = new Ordonnance();
$consultations = $ordonnance->getConsultations();
?>

<h2>Nouvelle ordonnance</h2>

<form method="POST" action="../../controllers/ordonnanceController.php">

    <label>Consultation</label><br>
    <select name="consultation_id" required>
        <?php foreach ($consultations as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= $c['nom'] ?> <?= $c['prenom'] ?> - <?= $c['date_consultation'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Médicaments</label><br>
    <textarea name="medicaments" required></textarea><br><br>

    <label>Recommandations</label><br>
    <textarea name="recommandations"></textarea><br><br>

    <button type="submit" name="add_ordonnance">Enregistrer</button>
</form>
