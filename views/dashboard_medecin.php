<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: auth/login.php');
    exit;
}

require_once '../classes/Database.php';
$pdo = Database::getInstance();

$stmt = $pdo->prepare("SELECT id FROM medecins WHERE user_id = ?");
$stmt->execute([$_SESSION['user']['id']]);
$medecinId = $stmt->fetchColumn();

if (!$medecinId) {
    die("Médecin introuvable");
}


// ======================
// STATS
// ======================
$rdvAujourdhui = $pdo->prepare("
    SELECT COUNT(*) FROM rendez_vous 
    WHERE medecin_id = ? AND DATE(date_rdv) = CURDATE()
");
$rdvAujourdhui->execute([$medecinId]);
$rdvCount = $rdvAujourdhui->fetchColumn();

$consultationsCount = $pdo->prepare("
    SELECT COUNT(*) FROM consultations c
    JOIN rendez_vous rv ON c.rendez_vous_id = rv.id
    WHERE rv.medecin_id = ?
");
$consultationsCount->execute([$medecinId]);
$totalConsultations = $consultationsCount->fetchColumn();

$ordonnancesCount = $pdo->prepare("
    SELECT COUNT(*) FROM ordonnances o
    JOIN consultations c ON o.consultation_id = c.id
    JOIN rendez_vous rv ON c.rendez_vous_id = rv.id
    WHERE rv.medecin_id = ?
");
$ordonnancesCount->execute([$medecinId]);
$totalOrdonnances = $ordonnancesCount->fetchColumn();

// ======================
// RDV DU JOUR
// ======================
$rdvs = $pdo->prepare("
    SELECT rv.*, p.nom, p.prenom
    FROM rendez_vous rv
    JOIN patients p ON rv.patient_id = p.id
    WHERE rv.medecin_id = ? AND DATE(rv.date_rdv) = CURDATE()
    ORDER BY rv.date_rdv ASC
");
$rdvs->execute([$medecinId]);
$rdvsJour = $rdvs->fetchAll();

// ======================
// HISTORIQUE CONSULTATIONS
// ======================
$consultations = $pdo->prepare("
    SELECT c.*, p.nom, p.prenom
    FROM consultations c
    JOIN rendez_vous rv ON c.rendez_vous_id = rv.id
    JOIN patients p ON rv.patient_id = p.id
    WHERE rv.medecin_id = ?
    ORDER BY c.date_consultation DESC
");
$consultations->execute([$medecinId]);
$consultationList = $consultations->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Médecin - Clinova</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        a { text-decoration: none; color: white; background: #007BFF; padding: 6px 10px; border-radius: 4px; }
    </style>
</head>
<body>

<h1>🩺 Dashboard Médecin</h1>
<a href="auth/logout.php">Déconnexion</a>

<hr>

<h2>📊 Résumé</h2>
<ul>
    <li>📅 Mes RDV aujourd’hui : <?= $rdvCount ?></li>
    <li>🩺 Consultations réalisées : <?= $totalConsultations ?></li>
    <li>📝 Ordonnances rédigées : <?= $totalOrdonnances ?></li>
</ul>

<hr>

<h2>📅 Mes rendez-vous du jour</h2>
<table>
    <tr>
        <th>Heure</th>
        <th>Patient</th>
        <th>Action</th>
    </tr>
    <?php foreach ($rdvsJour as $rdv): ?>
        <tr>
            <td><?= date('H:i', strtotime($rdv['date_rdv'])) ?></td>
            <td><?= $rdv['nom'].' '.$rdv['prenom'] ?></td>
            <td>
                <?php if ($rdv['status'] !== 'termine'): ?>
                    <a href="/CLINOVA/views/consultation/add.php?rendez_vous_id=<?= $rdv['id'] ?>">
                        Faire consultation
                    </a>
                <?php else: ?>
                    Consultation terminée
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<hr>

<h2>🩺 Historique des consultations</h2>
<table>
    <tr>
        <th>Patient</th>
        <th>Date</th>
        <th>Diagnostic</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($consultationList as $c): ?>
        <tr>
            <td><?= $c['nom'].' '.$c['prenom'] ?></td>
            <td><?= $c['date_consultation'] ?></td>
            <td><?= substr($c['diagnostic'], 0, 40) ?>...</td>
            <td>
                <a href="ordonnances/view.php?consultation_id=<?= $c['id'] ?>">Ordonnance</a> |
                <a href="factures/view.php?consultation_id=<?= $c['id'] ?>">Facture</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
