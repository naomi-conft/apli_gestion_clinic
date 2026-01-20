<?php
// Connexion à la base via la classe Database (UNIQUE méthode du projet)
require_once '../../classes/Database.php';

// Récupération de l'objet PDO
$db = Database::getInstance();

// Récupération des rendez-vous avec les patients
$rendezVous = $db->query("
    SELECT r.id, p.nom, p.prenom
    FROM rendez_vous r
    JOIN patients p ON r.patient_id = p.id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une consultation</title>
</head>
<body>

<h2>Nouvelle consultation</h2>

<form method="POST" action="../../controllers/consultationController.php">

    <label>Patient (via rendez-vous)</label><br>
    <select name="rendez_vous_id" required>
        <option value="">-- Sélectionner un patient --</option>
        <?php foreach ($rendezVous as $r): ?>
            <option value="<?= $r['id'] ?>">
                <?= htmlspecialchars($r['nom'] . ' ' . $r['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Symptômes</label><br>
    <textarea name="symptomes" required></textarea>
    <br><br>

    <label>Diagnostic</label><br>
    <textarea name="diagnostic" required></textarea>
    <br><br>

    <label>Traitement</label><br>
    <textarea name="traitement" required></textarea>
    <br><br>

    <button type="submit" name="add_consultation">Enregistrer</button>

</form>

</body>
</html>
