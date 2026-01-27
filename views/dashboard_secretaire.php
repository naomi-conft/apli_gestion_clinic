<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'secretaire') {
    header('Location: auth/login.php');
    exit;
}

require_once '../classes/Database.php';

$pdo = Database::getInstance();

/* ==========================
   STATISTIQUES
========================== */
$totalPatients = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$totalMedecins = $pdo->query("SELECT COUNT(*) FROM medecins")->fetchColumn();

$rdvAujourdhui = $pdo->query("
    SELECT COUNT(*) 
    FROM rendez_vous 
    WHERE DATE(date_rdv) = CURDATE()
")->fetchColumn();

$facturesNonPayees = $pdo->query("
    SELECT COUNT(*) 
    FROM factures 
    WHERE statut = 'non_paye'
")->fetchColumn();

/* ==========================
   RDV DU JOUR
========================== */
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

/* ==========================
   FACTURES NON PAYÉES
========================== */
$facturesNP = $pdo->query("
    SELECT f.id, f.montant, f.date_facture,
           p.nom, p.prenom
    FROM factures f
    JOIN consultations c ON f.consultation_id = c.id
    JOIN rendez_vous rv ON c.rendez_vous_id = rv.id
    JOIN patients p ON rv.patient_id = p.id
    WHERE f.statut = 'non_paye'
")->fetchAll();

/* ==========================
   TOUTES LES FACTURES
========================== */
$facturesToutes = $pdo->query("
    SELECT f.id, f.montant, f.statut, f.date_facture,
           p.nom, p.prenom
    FROM factures f
    JOIN consultations c ON f.consultation_id = c.id
    JOIN rendez_vous rv ON c.rendez_vous_id = rv.id
    JOIN patients p ON rv.patient_id = p.id
    ORDER BY f.date_facture DESC
")->fetchAll();

/* ==========================
   PAIEMENTS RÉCENTS
   (montant pris depuis FACTURES)
========================== */
$paiements = $pdo->query("
    SELECT 
        pa.date_paiement,
        pa.mode_paiement,
        f.montant,
        p.nom, p.prenom
    FROM paiements pa
    JOIN factures f ON pa.facture_id = f.id
    JOIN consultations c ON f.consultation_id = c.id
    JOIN rendez_vous rv ON c.rendez_vous_id = rv.id
    JOIN patients p ON rv.patient_id = p.id
    ORDER BY pa.date_paiement DESC
    LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Secrétaire - Clinova</title>
<style>
/* =====================
   RESET + BASE
===================== */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI','Roboto',sans-serif;}
body { background: linear-gradient(135deg,#f0faff,#d0f0ff); color:#1e293b; min-height:100vh; padding:20px; transition: all 0.3s ease;}
a { text-decoration:none; }

/* =====================
   HEADER
===================== */
.dashboard-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    background: linear-gradient(135deg,#3b82f6,#06b6d4);
    padding:15px 30px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
    margin-bottom:30px;
}
.dashboard-header h1 {
    color:white;
    text-align:center;
    flex:1;
    font-size:32px;
    font-weight:700;
}
.btn-back, .btn-logout {
    padding:10px 18px;
    border-radius:8px;
    font-weight:600;
    color:white;
    transition: all 0.3s ease;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
}
.btn-back { background: linear-gradient(135deg,#fbbf24,#f97316);}
.btn-back:hover { transform: translateY(-2px) scale(1.05); box-shadow:0 6px 16px rgba(0,0,0,0.25);}
.btn-logout { background: linear-gradient(135deg,#ef4444,#f87171);}
.btn-logout:hover { transform: translateY(-2px) scale(1.05); box-shadow:0 6px 16px rgba(0,0,0,0.25);}

/* =====================
   CARTES DE STATS
===================== */
.cards { display:flex; flex-wrap:wrap; gap:20px; justify-content:flex-start; margin-top:20px; }
.card {
    background: linear-gradient(135deg,#fef3c7,#fde68a);
    flex:1 1 220px;
    padding:25px 20px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    position:relative;
    overflow:hidden;
}
.card:hover { transform: translateY(-5px) scale(1.03); box-shadow:0 10px 25px rgba(0,0,0,0.2);}
.card strong { font-size:28px; color:#1e293b; display:block; margin-top:8px;}
.card .icon {
    font-size:40px;
    position:absolute;
    top:15px; right:15px;
    opacity:0.3;
}

/* =====================
   TABLES MODERNES
===================== */
table {
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.1);
}
th, td { padding:14px 12px; text-align:left; border-bottom:1px solid #e2e8f0;}
th { background: linear-gradient(135deg,#3b82f6,#06b6d4); color:white;}
tr:hover td { background: #fef3c7; transition: all 0.2s ease;}
.badge { padding:5px 10px; border-radius:8px; font-weight:600; color:white; font-size:0.85em;}
.badge.red { background:#ef4444;}
.badge.green { background:#22c55e;}
.badge.orange { background:#f97316;}

/* =====================
   ACTION RAPIDE
===================== */
ul { list-style:none; margin-top:10px; display:flex; flex-wrap:wrap; gap:10px;}
ul li a {
    background: linear-gradient(135deg,#22c55e,#4ade80);
    padding:10px 18px;
    border-radius:12px;
    font-weight:600;
    color:white;
    text-decoration:none;
    transition: all 0.3s ease;
}
ul li a:hover { transform: translateY(-2px) scale(1.05); box-shadow:0 6px 16px rgba(0,0,0,0.2);}

/* =====================
   MINI GRAPHIQUES
===================== */
.chart-bar { display:flex; align-items:flex-end; gap:5px; margin-top:15px; height:80px;}
.chart-bar div { width:20px; background:#3b82f6; border-radius:6px 6px 0 0; transition: all 0.4s ease; }

/* =====================
   TITRES
===================== */
h1,h2 { margin-bottom:20px; font-weight:700;}
h2 { font-size:26px; color:#0ea5e9; margin-top:30px;}

/* =====================
   RESPONSIVE
===================== */
@media(max-width:900px){
    .cards{flex-direction:column; justify-content:center;}
    table { width:100%; }
    .dashboard-header { flex-direction:column; gap:15px; text-align:center;}
    ul { flex-direction:column;}
}
</style>
</head>
<body>

<header class="dashboard-header">
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '#') ?>" class="btn-back">⬅ Retour</a>
    <h1>📋 Dashboard Secrétaire</h1>
    <a href="auth/logout.php" class="btn-logout">Déconnexion</a>
</header>

<h2>📊 Statistiques</h2>
<div class="cards">
    <div class="card">
        👤 Patients<br><strong><?= $totalPatients ?></strong>
        <div class="icon">👥</div>
        <div class="chart-bar">
            <?php for($i=0;$i<5;$i++): ?>
                <div style="height:<?= rand(40,80) ?>%"></div>
            <?php endfor; ?>
        </div>
    </div>
    <div class="card">
        👨‍⚕️ Médecins<br><strong><?= $totalMedecins ?></strong>
        <div class="icon">🩺</div>
        <div class="chart-bar">
            <?php for($i=0;$i<5;$i++): ?>
                <div style="height:<?= rand(20,70) ?>%"></div>
            <?php endfor; ?>
        </div>
    </div>
    <div class="card">
        📅 RDV aujourd’hui<br><strong><?= $rdvAujourdhui ?></strong>
        <div class="icon">📆</div>
        <div class="chart-bar">
            <?php for($i=0;$i<5;$i++): ?>
                <div style="height:<?= rand(30,90) ?>%"></div>
            <?php endfor; ?>
        </div>
    </div>
    <div class="card">
        💵 Factures non payées<br><strong><?= $facturesNonPayees ?></strong>
        <div class="icon">💳</div>
        <div class="chart-bar">
            <?php for($i=0;$i<5;$i++): ?>
                <div style="height:<?= rand(10,60) ?>%"></div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<h2>📅 Rendez-vous du jour</h2>
<table>
<tr>
    <th>Heure</th><th>Patient</th><th>Médecin</th><th>Statut</th>
</tr>
<?php foreach($rdvs as $r): ?>
<tr>
    <td><?= date('H:i', strtotime($r['date_rdv'])) ?></td>
    <td><?= $r['patient_nom'].' '.$r['patient_prenom'] ?></td>
    <td><?= $r['medecin_nom'].' '.$r['medecin_prenom'] ?></td>
    <td>
        <?php 
        $color = $r['status']=='confirmé'?'green':($r['status']=='annulé'?'red':'orange');
        ?>
        <span class="badge <?= $color ?>"><?= ucfirst($r['status']) ?></span>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h2>💵 Factures non payées</h2>
<table>
<tr>
<th>Patient</th><th>Montant</th><th>Date</th><th>Action</th>
</tr>
<?php foreach($facturesNP as $f): ?>
<tr>
    <td><?= $f['nom'].' '.$f['prenom'] ?></td>
    <td><?= $f['montant'] ?> FCFA</td>
    <td><?= $f['date_facture'] ?></td>
    <td><a href="paiement/add.php?facture_id=<?= $f['id'] ?>" class="btn-back">Encaisser</a></td>
</tr>
<?php endforeach; ?>
</table>


<h2>⚙️ Actions rapides</h2>
<ul>
<li><a href="patient/list.php">👥 Gérer les patients</a></li>
<li><a href="medecin/list.php">👨‍⚕️ Gérer les médecins</a></li>
<li><a href="rendez_vous/add.php">📅 Planifier rendez-vous</a></li>
<li><a href="facture/list.php">🧾 Historique des factures</a></li>
<li><a href="paiement/list.php">💳 Historique des paiements</a></li><br>
</ul>

</body>
</html>

