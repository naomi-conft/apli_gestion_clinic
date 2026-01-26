<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: auth/login.php');
    exit;
}

require_once '../classes/Database.php';
require_once 'partials/header.php';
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
$rdvAujourdhui = $pdo->prepare("SELECT COUNT(*) FROM rendez_vous WHERE medecin_id = ? AND DATE(date_rdv) = CURDATE()");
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
        /* =====================
   RESET + BASE
===================== */
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Helvetica Neue','Segoe UI','Roboto',sans-serif;
    transition: all 0.25s ease-in-out;
}

body {
    background: #fafafa; /* Instagram style background */
    color: #111;
    min-height: 100vh;
    padding: 20px;
}

/* =====================
   TITRES
===================== */
h1,h2,h3,h4 {
    font-weight: 600;
    margin-bottom: 15px;
}

h1 { font-size:32px; color:#262626; }
h2 { font-size:26px; color:#3897f0; margin-top:20px; }
h3 { font-size:22px; color:#555; }
h4 { font-size:18px; color:#999; }

/* =====================
   BOUTONS & LIENS
===================== */
a, button {
    display:inline-block;
    font-weight:500;
    padding:8px 16px;
    border-radius:12px;
    border:none;
    cursor:pointer;
    background: #3897f0; /* Instagram blue */
    color:white;
    text-decoration:none;
    text-align:center;
    transition: all 0.2s ease-in-out;
}

a:hover, button:hover {
    transform: scale(1.05);
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

button.danger, a.danger {
    background: #ed4956; /* Instagram red for danger */
}

/* =====================
   CARTES (Stats, Dashboard)
===================== */
.cards {
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-top:20px;
    justify-content:flex-start;
}

.card {
    background:white;
    flex:1 1 200px;
    padding:20px;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    text-align:center;
    transition: all 0.25s ease-in-out;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow:0 8px 20px rgba(0,0,0,0.12);
}

/* =====================
   TABLES
===================== */
table {
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

th, td {
    padding:12px 15px;
    border-bottom:1px solid #eee;
}

th {
    background:#fafafa;
    color:#262626;
    text-align:left;
}

tr:hover {
    background:#f0f0f0;
}

/* =====================
   FORMULAIRES
===================== */
form {
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.08);
    width:100%;
    max-width:450px;
    text-align:center;
    margin:30px auto;
}

input, select, textarea {
    width:100%;
    padding:12px;
    margin-bottom:18px;
    border-radius:12px;
    border:1px solid #dbdbdb;
    font-size:15px;
}

input:focus, select:focus, textarea:focus {
    outline:none;
    border-color:#3897f0;
    box-shadow:0 0 8px rgba(56,151,240,0.3);
}

/* =====================
   LOGIN / REGISTER
===================== */
.login-container {
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-box {
    padding:40px;
    border-radius:20px;
    width:400px;
    background:white;
    box-shadow:0 20px 40px rgba(0,0,0,0.08);
    text-align:center;
}

/* =====================
   MESSAGES D'ERREUR / SUCCESS
===================== */
.message {
    padding:10px 15px;
    border-radius:12px;
    margin-bottom:15px;
    font-weight:500;
}

.error { background:#fdecea; color:#b91c1c; }
.success { background:#e6f4ea; color:#166534; }

/* =====================
   SIDEBAR
===================== */
.sidebar {
    position:fixed;
    top:0;
    left:0;
    width:250px;
    height:100vh;
    background:white;
    padding:20px;
    box-shadow:2px 0 12px rgba(0,0,0,0.05);
}

.sidebar h2 {
    text-align:center;
    margin-bottom:30px;
}

.sidebar a {
    display:block;
    padding:12px 15px;
    margin-bottom:10px;
    border-radius:12px;
    color:#262626;
    text-decoration:none;
}

.sidebar a:hover {
    background:#f0f0f0;
    color:#3897f0;
}

/* =====================
   MAIN CONTENT
===================== */
.main {
    margin-left:270px;
    padding:30px;
}

/* =====================
   RESPONSIVE
===================== */
@media(max-width:900px){
    .cards{flex-direction:column; justify-content:center;}
    table, form { width:100%; }
    .main { margin-left:0; padding:20px; }
    .sidebar { width:100%; height:auto; position:relative; }
}

    </style>
</head>
<body>

<h1>🩺 Dashboard Médecin</h1>
<a href="auth/logout.php">Déconnexion</a>

<hr>

<h2>📊 Résumé</h2>
<div class="cards">
    <div class="card">📅 Mes RDV aujourd’hui<br><strong><?= $rdvCount ?></strong></div>
    <div class="card">🩺 Consultations réalisées<br><strong><?= $totalConsultations ?></strong></div>
    <div class="card">📝 Ordonnances rédigées<br><strong><?= $totalOrdonnances ?></strong></div>
</div>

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
                    <a href="/CLINOVA/views/consultation/add.php?rendez_vous_id=<?= $rdv['id'] ?>">Faire consultation</a>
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
                <a href="/CLINOVA/views/ordonnance/add.php?consultation_id=<?= $c['id'] ?>">Ordonnance</a> |
                <a href="/CLINOVA/views/facture/add.php?consultation_id=<?= $c['id'] ?>">Facture</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
