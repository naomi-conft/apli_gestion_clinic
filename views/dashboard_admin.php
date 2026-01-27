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
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - Clinova</title>
<style>
/* =====================
   RESET + BASE
===================== */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI','Roboto',sans-serif; transition: all 0.25s ease-in-out;}
body { background: linear-gradient(135deg,#f0faff,#d0f0ff); color:#1e293b; min-height:100vh; padding:20px; }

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
.btn-logout {
    padding:10px 18px;
    border-radius:8px;
    font-weight:600;
    color:white;
    background: linear-gradient(135deg,#ef4444,#f87171);
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    text-decoration:none;
}
.btn-logout:hover { transform: translateY(-2px) scale(1.05); box-shadow:0 6px 16px rgba(0,0,0,0.25);}

/* =====================
   CARTES DE STATS
===================== */
.cards { display:flex; flex-wrap:wrap; gap:20px; margin-top:20px; justify-content:flex-start; }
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
.card .icon { font-size:40px; position:absolute; top:15px; right:15px; opacity:0.3;}

/* =====================
   BOUTONS DE GESTION
===================== */
.admin-actions a {
    display:inline-block;
    margin:5px 10px 10px 0;
    padding:10px 18px;
    border-radius:12px;
    font-weight:600;
    color:white;
    text-decoration:none;
    background: linear-gradient(135deg,#22c55e,#4ade80);
    transition: all 0.3s ease;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}
.admin-actions a:hover { transform: translateY(-2px) scale(1.05); box-shadow:0 6px 16px rgba(0,0,0,0.25);}

/* =====================
   TABLES MODERNES
===================== */
table { width:100%; border-collapse:collapse; margin-top:20px; border-radius:12px; overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.1);}
th, td { padding:14px 12px; text-align:left; border-bottom:1px solid #e2e8f0;}
th { background: linear-gradient(135deg,#3b82f6,#06b6d4); color:white;}
tr:hover td { background: #fef3c7; transition: all 0.2s ease;}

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
    .admin-actions a{ width:100%; text-align:center; }
}
</style>
</head>
<body>

<header class="dashboard-header">
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '#') ?>" class="btn-back">⬅ Retour</a>
    <h1>🛡️ Dashboard Administrateur</h1>
    <a href="auth/logout.php" class="btn-logout">Déconnexion</a>
</header>

<h2>📊 Statistiques</h2>
<div class="cards">
    <div class="card">👤 Patients<br><strong class="count" data-count="<?= $stats['patients'] ?>">0</strong><div class="icon">👤</div></div>
    <div class="card">👨‍⚕️ Médecins<br><strong class="count" data-count="<?= $stats['medecins'] ?>">0</strong><div class="icon">👨‍⚕️</div></div>
    <div class="card">📅 RDV aujourd’hui<br><strong class="count" data-count="<?= $stats['rdv'] ?>">0</strong><div class="icon">📅</div></div>
    <div class="card">🩺 Consultations<br><strong class="count" data-count="<?= $stats['consultations'] ?>">0</strong><div class="icon">🩺</div></div>
    <div class="card">💰 Factures payées<br><strong class="count" data-count="<?= $stats['factures_payees'] ?>">0</strong><div class="icon">💰</div></div>
    <div class="card">⚠️ Factures impayées<br><strong class="count" data-count="<?= $stats['factures_impayees'] ?>">0</strong><div class="icon">⚠️</div></div>
    <div class="card">👥 Utilisateurs<br><strong class="count" data-count="<?= $stats['users'] ?>">0</strong><div class="icon">👥</div></div>
</div>

<h2>⚙️ Gestion</h2>
<div class="admin-actions">
    <a href="users/list.php">Utilisateurs</a>
    <a href="patient/">Patients</a>
    <a href="medecin/">Médecins</a>
    <a href="rendez_vous/">Rendez-vous</a>
    <a href="facture/">Factures</a>
    <a href="paiement/">Paiements</a>
</div>

<h2>🕒 Dernières consultations</h2>
<table>
<tr><th>Date</th><th>Patient</th><th>Médecin</th></tr>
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
<tr><th>Date</th><th>Patient</th><th>Montant</th></tr>
<?php foreach ($recentPaiements as $p) : ?>
<tr>
<td><?= $p['date_paiement'] ?></td>
<td><?= $p['patient_nom'].' '.$p['patient_prenom'] ?></td>
<td><?= $p['montant_paye'] ?> FCFA</td>
</tr>
<?php endforeach; ?>
</table>

<script>
// ANIMATION DES CHIFFRES
document.querySelectorAll('.count').forEach(el => {
    let target = +el.dataset.count;
    let current = 0;
    let step = Math.ceil(target/50);
    let interval = setInterval(()=>{
        current += step;
        if(current >= target){ current = target; clearInterval(interval); current = target; }
        el.textContent = current;
    }, 20);
});
</script>

</body>
</html>
