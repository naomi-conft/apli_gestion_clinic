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
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Médecin - Clinova</title>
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
   TABLES MODERNES
===================== */
table { width:100%; border-collapse:collapse; margin-top:20px; border-radius:12px; overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.1);}
th, td { padding:14px 12px; text-align:left; border-bottom:1px solid #e2e8f0;}
th { background: linear-gradient(135deg,#3b82f6,#06b6d4); color:white;}
tr:hover td { background: #fef3c7; transition: all 0.2s ease;}
.badge { padding:5px 10px; border-radius:8px; font-weight:600; color:white; font-size:0.85em;}
.badge.red { background:#ef4444;}
.badge.green { background:#22c55e;}
.badge.orange { background:#f97316;}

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

/* =====================
   ACTION RAPIDE
===================== */
ul { list-style:none; margin-top:10px; display:flex; flex-wrap:wrap; gap:10px;}
ul li a { background: linear-gradient(135deg,#22c55e,#4ade80); padding:10px 18px; border-radius:12px; font-weight:600; color:white; text-decoration:none; transition: all 0.3s ease; }
ul li a:hover { transform: translateY(-2px) scale(1.05); box-shadow:0 6px 16px rgba(0,0,0,0.2);}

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
    table, form { width:100%; }
}
</style>
</head>
<body>

<header class="dashboard-header">
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '#') ?>" class="btn-back">⬅ Retour</a>
    <h1>🩺 Dashboard Médecin</h1>
    <a href="auth/logout.php" class="btn-logout">Déconnexion</a>
</header>

<h2>📊 Résumé</h2>
<div class="cards">
    <div class="card">📅 Mes RDV aujourd’hui<br><strong class="count" data-count="<?= $rdvCount ?>">0</strong><div class="icon">📆</div></div>
    <div class="card">🩺 Consultations réalisées<br><strong class="count" data-count="<?= $totalConsultations ?>">0</strong><div class="icon">🩺</div></div>
    <div class="card">📝 Ordonnances rédigées<br><strong class="count" data-count="<?= $totalOrdonnances ?>">0</strong><div class="icon">📝</div></div>
</div>

<h2>📅 Mes rendez-vous du jour</h2>
<table>
<tr>
    <th>Heure</th><th>Patient</th><th>Action</th>
</tr>
<?php foreach ($rdvsJour as $rdv): ?>
<tr>
    <td><?= date('H:i', strtotime($rdv['date_rdv'])) ?></td>
    <td><?= $rdv['nom'].' '.$rdv['prenom'] ?></td>
    <td>
        <?php if ($rdv['status'] !== 'termine'): ?>
            <a href="/CLINOVA/views/consultation/add.php?rendez_vous_id=<?= $rdv['id'] ?>">Faire consultation</a>
        <?php else: ?>
            <span class="badge green">Terminé</span>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h2>🩺 Historique des consultations</h2>
<table>
<tr>
    <th>Patient</th><th>Date</th><th>Diagnostic</th><th>Actions</th>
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

<script>
// ANIMATION CHIFFRES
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

