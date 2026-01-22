<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: ../../auth/login.php');
    exit;
}

require_once '../../classes/Ordonnance.php';

$ordonnance = new Ordonnance();
$medecinId = $_SESSION['user']['id'];

$consultations = $ordonnance->getConsultationsByMedecin($medecinId);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle ordonnance</title>
    <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
</head>
<body>

<h2>📝 Nouvelle ordonnance</h2>

<form method="POST" action="../../controllers/ordonnanceController.php">

    <label>Consultation</label><br>
    <select name="consultation_id" required>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($consultations as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['nom'].' '.$c['prenom'].' - '.$c['date_consultation']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Médicaments</label><br>
    <textarea name="medicaments" required></textarea><br><br>

    <label>Recommandations</label><br>
    <textarea name="recommandations"></textarea><br><br>

    <button type="submit" name="add_ordonnance">Enregistrer</button>
</form>

</body>
</html>
