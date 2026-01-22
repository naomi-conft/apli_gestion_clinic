<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: ../../auth/login.php');
    exit;
}

require_once '../../classes/Database.php';

$db = Database::getInstance();
$medecinId = $_SESSION['user']['id'];

// RDV du médecin connecté uniquement + non terminés
$rendezVous = $db->prepare("
    SELECT r.id, p.nom, p.prenom
    FROM rendez_vous r
    JOIN patients p ON r.patient_id = p.id
    WHERE r.medecin_id = ?
    AND r.status != 'termine'
");
$rendezVous->execute([$medecinId]);
$rendezVous = $rendezVous->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle consultation</title>
    <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
</head>
<body>

<h2>🩺 Nouvelle consultation</h2>

<form method="POST" action="../../controllers/consultationController.php">

    <label>Patient (via rendez-vous)</label><br>
    <select name="rendez_vous_id" required>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($rendezVous as $r): ?>
            <option value="<?= $r['id'] ?>">
                <?= htmlspecialchars($r['nom'].' '.$r['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Symptômes</label><br>
    <textarea name="symptomes" required></textarea><br><br>

    <label>Diagnostic</label><br>
    <textarea name="diagnostic" required></textarea><br><br>

    <label>Traitement</label><br>
    <textarea name="traitement" required></textarea><br><br>

    <button type="submit" name="add_consultation">Enregistrer</button>

</form>

</body>
</html>
