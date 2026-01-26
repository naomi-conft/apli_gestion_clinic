<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'secretaire') {
    header('Location: auth/login.php');
    exit;
}

require_once '../classes/Database.php';
require_once 'partials/header.php';
$pdo = Database::getInstance();

// STATISTIQUES
$totalPatients = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$totalMedecins = $pdo->query("SELECT COUNT(*) FROM medecins")->fetchColumn();

$rdvAujourdhui = $pdo->query("SELECT COUNT(*) FROM rendez_vous WHERE DATE(date_rdv) = CURDATE()")->fetchColumn();

$facturesNonPayees = $pdo->query("SELECT COUNT(*) FROM factures WHERE statut = 'non_paye'")->fetchColumn();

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
        /* =====================
           RESET + BASE
        ====================== */
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI','Roboto',sans-serif; }
        body { background: linear-gradient(135deg,#f0f4f8,#d9e2ec); color:#1f2937; padding:20px; min-height:100vh; }

        body.dark { background: linear-gradient(135deg,#1f2937,#111827); color:#f8fafc; }

        h1,h2,h3,h4 { font-weight:600; margin-bottom:15px; }
        h1 { font-size:32px; color:#111827; }
        body.dark h1 { color:#f8fafc; }
        h2 { font-size:26px; color:#3b82f6; margin-top:20px;}
        body.dark h2 { color:#60a5fa; }

        /* =====================
           LIENS & BOUTONS
        ====================== */
        a, button {
            display:inline-block; font-weight:600; padding:10px 16px; border-radius:8px; border:none;
            cursor:pointer; background-color:#3b82f6; color:white; text-decoration:none; transition:all 0.3s ease;
        }
        a:hover, button:hover { background-color:#2563eb; transform:translateY(-1px); }
        button.danger, a.danger { background-color:#ef4444; }
        button.danger:hover, a.danger:hover { background-color:#dc2626; }

        /* =====================
           CARDS
        ====================== */
        .cards { display:flex; flex-wrap:wrap; gap:20px; margin-top:20px; justify-content:flex-start; }
        .card {
            background-color:white; padding:20px; flex:1 1 200px; border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1); text-align:center; transition:all 0.3s ease;
        }
        .card:hover { transform:translateY(-2px); box-shadow:0 6px 16px rgba(0,0,0,0.15); }
        body.dark .card { background-color:#1f2937; color:#f8fafc; }

        /* =====================
           TABLES
        ====================== */
        table {
            width:100%; border-collapse:collapse; margin-top:20px;
            background-color:white; border-radius:8px; overflow:hidden;
            box-shadow:0 4px 12px rgba(0,0,0,0.05);
        }
        body.dark table { background-color:#1f2937; }
        th, td { padding:12px; border-bottom:1px solid #e5e7eb; }
        body.dark th, body.dark td { border-color:#374151; }
        th { background-color:#3b82f6; color:white; text-align:left; }
        tr:hover { background-color:#e0f2fe; }
        body.dark tr:hover { background-color:#374151; }

        /* =====================
           FORMULAIRES CENTRÉS
        ====================== */
        form { width:400px; max-width:90%; padding:30px; border-radius:12px; background-color:white;
               box-shadow:0 4px 12px rgba(0,0,0,0.1); position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);}
        body.dark form { background-color:#1f2937; color:#f8fafc; }
        input, textarea, select { width:100%; padding:12px; margin-bottom:12px; border-radius:6px; border:1px solid #cbd5e1; }
        body.dark input, body.dark textarea, body.dark select { background-color:#111827; border-color:#374151; color:#f8fafc; }

        /* =====================
           LISTES
        ====================== */
        ul { list-style:none; margin-top:10px; }
        ul li { margin-bottom:10px; }

        /* =====================
           RESPONSIVE
        ====================== */
        @media(max-width:900px){
            .cards{justify-content:center; flex-direction:column;}
            table, form { width:90%; }
        }
    </style>
</head>
<body>

<h1>Dashboard Secrétaire</h1>
<a href="auth/logout.php">Déconnexion</a>

<hr>

<h2>📊 Résumé</h2>
<div class="cards">
    <div class="card">👤 Patients<br><strong><?= $totalPatients ?></strong></div>
    <div class="card">👨‍⚕️ Médecins<br><strong><?= $totalMedecins ?></strong></div>
    <div class="card">📅 RDV aujourd’hui<br><strong><?= $rdvAujourdhui ?></strong></div>
    <div class="card">💵 Factures non payées<br><strong><?= $facturesNonPayees ?></strong></div>
</div>

<hr>

<h2>📅 Rendez-vous du jour</h2>
<table>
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
<table>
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
            <td><a href="paiement/add.php?facture_id=<?= $f['id'] ?>">Encaisser</a></td>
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
