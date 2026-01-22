<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'secretaire') {
    header('Location: auth/login.php');
    exit;
}

require_once '../classes/Database.php';
$pdo = Database::getInstance();

// STATISTIQUES
$totalPatients = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$totalMedecins = $pdo->query("SELECT COUNT(*) FROM medecins")->fetchColumn();

$rdvAujourdhui = $pdo->query("
    SELECT COUNT(*) FROM rendez_vous 
    WHERE DATE(date_rdv) = CURDATE()
")->fetchColumn();

$facturesNonPayees = $pdo->query("
    SELECT COUNT(*) FROM factures 
    WHERE statut = 'non_paye'
")->fetchColumn();

// RDV DU JOUR
$rdvs = $pdo->query("
    SELECT rv.date_rdv, rv.status,
           p.nom AS patient_nom, p.prenom AS patient_prenom,
           m.nom AS medecin_nom, m.prenom AS medecin_prenom
    FROM rendez_vous rv
    JOIN patients p ON rv.patient_id = p.id
    JOIN medecins m ON rv.medecin_id = m.id
    WHERE DATE(rv.date_rdv) = CURDATE()
    ORDER BY rv.date_rdv ASC
")->fetchAll();

// FACTURES NON PAYÉES
$factures = $pdo->query("
    SELECT f.id, f.montant, f.date_facture,
           p.nom, p.prenom
    FROM factures f
    JOIN consultations c ON f.consultation_id = c.id
    JOIN rendez_vous rv ON c.rendez_vous_id = rv.id
    JOIN patients p ON rv.patient_id = p.id
    WHERE f.statut = 'non_paye'
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Secrétaire - Clinova</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .cards { display: flex; gap: 15px; flex-wrap: wrap; }
        .card {
            background: #f5f5f5;
            padding: 15px;
            width: 200px;
            border-radius: 8px;
            text-align: center;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #eee; }
        a { text-decoration: none; color: white; background: #007BFF; padding: 6px 10px; border-radius: 4px; }
    </style>
</head>
<body>

<h1>Dashboard Secrétaire</h1>
<a href="auth/logout.php">Déconnexion</a>

<hr>

<h2>📊 Résumé</h2>
<ul>
    <li>👤 Patients : <?= $totalPatients ?></li>
    <li>👨‍⚕️ Médecins : <?= $totalMedecins ?></li>
    <li>📅 RDV aujourd’hui : <?= $rdvAujourdhui ?></li>
    <li>💵 Factures non payées : <?= $facturesNonPayees ?></li>
</ul>

<hr>

<h2>📅 Rendez-vous du jour</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Heure</th>
        <th>Patient</th>
        <th>Médecin</th>
        <th>Statut</th>
    </tr>
    <?php foreach ($rdvs as $rdv): ?>
        <tr>
            <td><?= date('H:i', strtotime($rdv['date_rdv'])) ?></td>
            <td><?= $rdv['patient_nom'].' '.$rdv['patient_prenom'] ?></td>
            <td><?= $rdv['medecin_nom'].' '.$rdv['medecin_prenom'] ?></td>
            <td><?= $rdv['status'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<hr>

<h2>💵 Factures non payées</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Patient</th>
        <th>Montant</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    <?php foreach ($factures as $f): ?>
        <tr>
            <td><?= $f['nom'].' '.$f['prenom'] ?></td>
            <td><?= $f['montant'] ?></td>
            <td><?= $f['date_facture'] ?></td>
            <td>
                <a href="paiement/add.php?facture_id=<?= $f['id'] ?>">Encaisser</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<hr>

<h2>⚙️ Actions rapides</h2>
<ul>
    <li><a href="patient/add.php">➕ Nouveau patient</a></li>
    <li><a href="medecin/add.php">➕ Nouveau médecin</a></li>
    <li><a href="rendez_vous/add.php">📅 Planifier rendez-vous</a></li>
</ul>

</body>
</html>
