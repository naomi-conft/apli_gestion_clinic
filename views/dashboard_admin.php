<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /CLINOVA/views/auth/login.php');
    exit;
}

require_once '../classes/Database.php';
$pdo = Database::getInstance();

/* ======================
   STATISTIQUES
====================== */
$stats = [
    'patients' => $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn(),
    'medecins' => $pdo->query("SELECT COUNT(*) FROM medecins")->fetchColumn(),
    'rdv' => $pdo->query("SELECT COUNT(*) FROM rendez_vous WHERE DATE(date_rdv)=CURDATE()")->fetchColumn(),
    'consultations' => $pdo->query("SELECT COUNT(*) FROM consultations")->fetchColumn(),
    'factures_payees' => $pdo->query("SELECT COUNT(*) FROM factures WHERE statut='paye'")->fetchColumn(),
    'factures_impayees' => $pdo->query("SELECT COUNT(*) FROM factures WHERE statut='non_paye'")->fetchColumn(),
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn()
];

/* ======================
   ACTIVITÉ RÉCENTE
====================== */
$recentConsultations = $pdo->query("
    SELECT c.date_consultation,
           p.nom AS patient_nom, p.prenom AS patient_prenom,
           m.nom AS medecin_nom
    FROM consultations c
    JOIN rendez_vous r ON c.rendez_vous_id = r.id
    JOIN patients p ON r.patient_id = p.id
    JOIN medecins m ON r.medecin_id = m.id
    ORDER BY c.date_consultation DESC
    LIMIT 5
")->fetchAll();

$recentPaiements = $pdo->query("
    SELECT pa.date_paiement, pa.montant_paye,
           p.nom AS patient_nom, p.prenom AS patient_prenom
    FROM paiements pa
    JOIN factures f ON pa.facture_id = f.id
    JOIN consultations c ON f.consultation_id = c.id
    JOIN rendez_vous r ON c.rendez_vous_id = r.id
    JOIN patients p ON r.patient_id = p.id
    ORDER BY pa.date_paiement DESC
    LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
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

<h1>🛡️ Dashboard Administrateur</h1>

<div class="cards">
    <div class="card">👤 Patients<br><strong><?= $stats['patients'] ?></strong></div>
    <div class="card">👨‍⚕️ Médecins<br><strong><?= $stats['medecins'] ?></strong></div>
    <div class="card">📅 RDV aujourd’hui<br><strong><?= $stats['rdv'] ?></strong></div>
    <div class="card">🩺 Consultations<br><strong><?= $stats['consultations'] ?></strong></div>
    <div class="card">💰 Factures payées<br><strong><?= $stats['factures_payees'] ?></strong></div>
    <div class="card">⚠️ Factures impayées<br><strong><?= $stats['factures_impayees'] ?></strong></div>
    <div class="card">👥 Utilisateurs<br><strong><?= $stats['users'] ?></strong></div>
</div>

<hr>

<h2>⚙️ Gestion</h2>
<p>
    <a href="users/list.php">Utilisateurs</a>
    <a href="patient/">Patients</a>
    <a href="medecin/">Médecins</a>
    <a href="rendez_vous/">Rendez-vous</a>
    <a href="facture/">Factures</a>
    <a href="paiement/">Paiements</a>
</p>

<hr>

<h2>🕒 Dernières consultations</h2>
<table>
    <tr>
        <th>Date</th>
        <th>Patient</th>
        <th>Médecin</th>
    </tr>
    <?php foreach ($recentConsultations as $c) : ?>
    <tr>
        <td><?= $c['date_consultation'] ?></td>
        <td><?= $c['patient_nom'].' '.$c['patient_prenom'] ?></td>
        <td><?= $c['medecin_nom'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>💳 Derniers paiements</h2>
<table>
    <tr>
        <th>Date</th>
        <th>Patient</th>
        <th>Montant</th>
    </tr>
    <?php foreach ($recentPaiements as $p) : ?>
    <tr>
        <td><?= $p['date_paiement'] ?></td>
        <td><?= $p['patient_nom'].' '.$p['patient_prenom'] ?></td>
        <td><?= $p['montant_paye'] ?> FCFA</td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
