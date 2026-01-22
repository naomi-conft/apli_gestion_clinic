<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: ../../auth/login.php');
    exit;
}

require_once '../../classes/Ordonnance.php';

$ordonnance = new Ordonnance();
$medecinId = $_SESSION['user']['id'];

$ordonnances = $ordonnance->getAllByMedecin($medecinId);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des ordonnances</title>
    <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
</head>
<body>

<h2>📄 Mes ordonnances</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Patient</th>
        <th>Médicaments</th>
        <th>Recommandations</th>
    </tr>

    <?php foreach ($ordonnances as $o): ?>
        <tr>
            <td><?= htmlspecialchars($o['nom'].' '.$o['prenom']) ?></td>
            <td><?= nl2br(htmlspecialchars($o['medicaments'])) ?></td>
            <td><?= nl2br(htmlspecialchars($o['recommandations'])) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
