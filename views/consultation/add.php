<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'medecin') {
    header('Location: ../../views/auth/login.php');
    exit;
}
require_once '../partials/header.php';
require_once '../../classes/Database.php';

$db = Database::getInstance();
$stmt = $db->prepare("SELECT id FROM medecins WHERE user_id = ?");
$stmt->execute([$_SESSION['user']['id']]);
$medecinId = $stmt->fetchColumn();

if (!$medecinId) {
    die("Médecin introuvable");
}


$rendezVousIdAuto = $_GET['rendez_vous_id'] ?? null;

// RDV du médecin connecté uniquement
$stmt = $db->prepare("
    SELECT r.id, p.nom, p.prenom, r.date_rdv
    FROM rendez_vous r
    JOIN patients p ON r.patient_id = p.id
    WHERE r.medecin_id = ?
      AND r.status != 'termine'
    ORDER BY r.date_rdv ASC
");
$stmt->execute([$medecinId]);
$rendezVous = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nouvelle consultation</title>
<style>
/* =====================
   RESET + BASE
===================== */
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI','Roboto',sans-serif;
    transition: all 0.25s ease-in-out;
}

body {
    background: linear-gradient(135deg, #cce7ff, #fff9d9);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color:#1e293b;
    overflow: hidden;
}

/* Dark mode */
body.dark {
    background: linear-gradient(135deg, #1f2937, #111827);
    color:#f8fafc;
}

/* =====================
   FORMULAIRE
===================== */
form {
    background: linear-gradient(135deg,#60a5fa,#fcd34d);
    padding: 45px 40px;
    border-radius: 25px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 480px;
    text-align: center;
    backdrop-filter: blur(12px);
    position: relative;
    animation: slideUp 0.6s ease;
}

body.dark form {
    background: rgba(31,41,55,0.85);
}

/* =====================
   TITRE
===================== */
h2 {
    font-size: 30px;
    margin-bottom: 30px;
    font-weight:700;
    color: #0284c7;
}

body.dark h2 {
    color: #60a5fa;
}

/* =====================
   LABELS
===================== */
label {
    display:block;
    text-align:left;
    font-weight:600;
    margin-bottom:6px;
    color:#1e293b;
}

body.dark label {
    color:#f8fafc;
}

/* =====================
   INPUTS & SELECTS & TEXTAREAS
===================== */
input, select, textarea {
    width: 100%;
    padding: 16px;
    margin-bottom: 20px;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
    font-size: 16px;
    transition: all 0.3s ease;
    font-family:'Segoe UI','Roboto',sans-serif;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #0284c7;
    box-shadow: 0 0 12px rgba(2,132,199,0.5);
}

body.dark input, body.dark select, body.dark textarea {
    background: rgba(255,255,255,0.1);
    color: #f8fafc;
    border-color: #475569;
}

textarea {
    min-height: 80px;
    resize: vertical;
}

/* =====================
   BOUTON PREMIUM
===================== */
button {
    width: 100%;
    padding: 16px;
    border: none;
    border-radius: 14px;
    background: linear-gradient(135deg,#3b82f6,#06b6d4);
    color: white;
    font-size: 17px;
    font-weight: 700;
    cursor: pointer;
    overflow: hidden;
    position: relative;
    transition: all 0.3s ease;
}

button::before {
    content:'';
    position:absolute;
    top:0; left:-100%;
    width:100%; height:100%;
    background: rgba(255,255,255,0.2);
    transform: skewX(-20deg);
    transition: all 0.5s;
}

button:hover::before {
    left:100%;
}

button:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 12px 30px rgba(0,0,0,0.25);
}

/* =====================
   MESSAGE ERREUR
===================== */
.error-message {
    margin-top: 18px;
    color: #dc2626;
    font-weight: 600;
    font-size: 15px;
    animation: fadeIn 0.5s ease;
}

body.dark .error-message {
    color: #f87171;
}

/* =====================
   ANIMATIONS
===================== */
@keyframes slideUp {
    from { opacity:0; transform: translateY(80px); }
    to { opacity:1; transform: translateY(0); }
}

@keyframes fadeIn {
    from { opacity:0; }
    to { opacity:1; }
}

/* =====================
   RESPONSIVE
===================== */
@media(max-width:480px){
    form { padding:35px 25px; }
    h2 { font-size:26px; }
    input, select, textarea { padding:14px; font-size:15px; }
    button { padding:14px; font-size:16px; }
}
</style>
</head>
<body>

<form method="POST" action="/CLINOVA/controllers/consultationController.php">
    <h2>🩺 Nouvelle consultation</h2>

    <label>Patient (via rendez-vous)</label>
    <select name="rendez_vous_id" required <?= $rendezVousIdAuto ? 'readonly disabled' : '' ?>>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($rendezVous as $r): ?>
            <option value="<?= $r['id'] ?>"
                <?= ($rendezVousIdAuto == $r['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($r['nom'].' '.$r['prenom'].' - '.date('H:i', strtotime($r['date_rdv']))) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if ($rendezVousIdAuto): ?>
        <input type="hidden" name="rendez_vous_id" value="<?= $rendezVousIdAuto ?>">
    <?php endif; ?>

    <label>Symptômes</label>
    <textarea name="symptomes" required></textarea>

    <label>Diagnostic</label>
    <textarea name="diagnostic" required></textarea>

    <label>Traitement</label>
    <textarea name="traitement" required></textarea>

    <button type="submit" name="add_consultation">Enregistrer la consultation</button>
</form>

</body>
</html>
