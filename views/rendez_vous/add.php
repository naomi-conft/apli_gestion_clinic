<?php
require_once '../../classes/RendezVous.php';
$rdv = new RendezVous();

$patients = $rdv->getPatients();
$medecins = $rdv->getMedecins();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Ajouter un rendez-vous</title>
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
    </head>
    <body>
        <h2>Nouveau rendez-vous</h2>

        <form method="POST" action="../../controllers/rendezVousController.php">

            <label>Patient</label><br>
            <select name="patient_id" required>
                <?php foreach ($patients as $p): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= $p['nom'] ?> <?= $p['prenom'] ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Médecin</label><br>
            <select name="medecin_id" required>
                <?php foreach ($medecins as $m): ?>
                    <option value="<?= $m['id'] ?>">
                        <?= $m['nom'] ?> <?= $m['prenom'] ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Date du rendez-vous</label><br>
            <input type="datetime-local" name="date_rdv" required><br><br>

            <button type="submit" name="add_rdv">Enregistrer</button>
        </form>
    </body>
</html>