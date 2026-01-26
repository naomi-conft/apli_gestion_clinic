<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /CLINOVA/views/auth/login.php');
    exit;
}

require_once '../classes/Database.php';
require_once 'partials/header.php';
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
/* =====================
   RESET + BASE
===================== */
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI','Roboto',sans-serif;
}

body {
    background: linear-gradient(135deg,#f0faff,#fff9d9);
    color:#111827;
    min-height:100vh;
    padding:20px;
    transition: all 0.3s ease;
}

body.dark {
    background: linear-gradient(135deg,#1f2937,#111827);
    color:#f8fafc;
}

/* =====================
   TITRES
===================== */
h1,h2,h3,h4 { font-weight:600; margin-bottom:15px; }
h1 { font-size:32px; color:#111827; }
body.dark h1 { color:#f8fafc; }
h2 { font-size:26px; color:#3b82f6; margin-top:20px;}
body.dark h2 { color:#60a5fa; }

/* =====================
   BOUTONS & LIENS
===================== */
a, button {
    display:inline-block;
    font-weight:600;
    padding:10px 16px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    background: linear-gradient(135deg, #3d8ef0, #a79a63);
    color:white;
    text-decoration:none;
    transition: all 0.3s ease;
}

a:hover, button:hover {
    transform: translateY(-1px) scale(1.02);
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

button.danger, a.danger {
    background: linear-gradient(135deg, #ef4444, #f87171);
}

button.danger:hover, a.danger:hover {
    background: linear-gradient(135deg, #dc2626, #f87171);
}

/* =====================
   CARTES DE STATS
===================== */
.cards {
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-top:20px;
    justify-content:flex-start;
}

.card {
    background-color:white;
    flex:1 1 200px;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    text-align:center;
    transition: all 0.3s ease;
}

.card:hover {
    transform:translateY(-2px);
    box-shadow:0 6px 16px rgba(0,0,0,0.15);
}

body.dark .card {
    background-color:#1f2937;
    color:#f8fafc;
}

/* =====================
   TABLES
===================== */
table {
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background-color:white;
    border-radius:8px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

body.dark table { background-color:#1f2937; }

th, td {
    padding:12px;
    border-bottom:1px solid #e5e7eb;
}

body.dark th, body.dark td { border-color:#374151; }

th {
    background-color:#3b82f6;
    color:white;
    text-align:left;
}

tr:hover {
    background-color:#e0f2fe;
}

body.dark tr:hover {
    background-color:#374151;
}

/* =====================
   LISTES ET ACTIONS RAPIDES
===================== */
ul { list-style:none; margin-top:10px; }
ul li { margin-bottom:10px; }

/* =====================
   FORMULAIRES
===================== */
form {
    background: rgba(255,255,255,0.85);
    padding:40px 35px;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
    width:100%;
    max-width:450px;
    text-align:center;
    margin:30px auto;
    backdrop-filter: blur(10px);
}

body.dark form {
    background: rgba(31,41,55,0.85);
}

input, select, textarea {
    width:100%;
    padding:14px;
    margin-bottom:20px;
    border-radius:12px;
    border:1px solid #cbd5e1;
    font-size:16px;
}

input:focus, select:focus, textarea:focus {
    outline:none;
    border-color:#0284c7;
    box-shadow:0 0 10px rgba(2,132,199,0.4);
}

body.dark input, body.dark select, body.dark textarea {
    background: rgba(255,255,255,0.1);
    color:#f8fafc;
    border-color:#475569;
}

/* =====================
   MESSAGES D'ERREUR
===================== */
.error-message {
    margin-top:15px;
    color:#dc2626;
    font-weight:600;
}

body.dark .error-message {
    color:#f87171;
}

/* =====================
   RESPONSIVE
===================== */
@media(max-width:900px){
    .cards{justify-content:center; flex-direction:column;}
    table { width:100%; }
    form { padding:30px 20px; }
}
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
