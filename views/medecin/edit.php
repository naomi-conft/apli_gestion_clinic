<?php
session_start();

// Sécurité : seulement admin / secrétaire
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin','secretaire'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../../classes/Medecin.php';
require_once '../partials/header.php';

$medecinObj = new Medecin();

// Vérification ID
if (!isset($_GET['id'])) {
    echo "Médecin non sélectionné";
    exit;
}

$id = intval($_GET['id']);
$m = $medecinObj->getById($id);

if (!$m) {
    echo "Médecin introuvable";
    exit;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Modifier Médecin</title>
        <style>
        /* =====================
           RESET + BASE
        ====================== */
        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI','Roboto',sans-serif;
        }

        body {
            background: linear-gradient(135deg, #cce7ff, #fff9d9);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color:#111827;
        }

        body.dark {
            background: linear-gradient(135deg, #1f2937, #111827);
            color:#f8fafc;
        }

        /* =====================
           CONTAINER FORMULAIRE
        ====================== */
        form {
            background: linear-gradient(135deg, #60a5fa, #fcd34d);
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
            backdrop-filter: blur(10px);
            animation: slideUp 0.6s ease;
        }

        body.dark form {
            background: rgba(31,41,55,0.85);
        }

        h2 {
            font-size: 28px;
            margin-bottom: 30px;
            color: #0284c7;
        }

        body.dark h2 {
            color: #60a5fa;
        }

        /* =====================
           INPUTS
        ====================== */
        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #0284c7;
            box-shadow: 0 0 10px rgba(2,132,199,0.4);
        }

        body.dark input {
            background: rgba(255,255,255,0.1);
            color: #f8fafc;
            border-color: #475569;
        }

        /* =====================
           BOUTON
        ====================== */
        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #1178f5;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        button:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        /* =====================
           MESSAGE ERREUR
        ====================== */
        .error-message {
            margin-top: 15px;
            color: #dc2626;
            font-weight: 600;
        }

        body.dark .error-message {
            color: #f87171;
        }

        /* =====================
           ANIMATION
        ====================== */
        @keyframes slideUp {
            from { opacity:0; transform: translateY(60px); }
            to { opacity:1; transform: translateY(0); }
        }

        /* =====================
           RESPONSIVE
        ====================== */
        @media(max-width:480px){
            form { padding:30px 20px; }
            h2 { font-size:24px; }
        }
    </style>
    </head>
    <body>

        <h1>Modifier Médecin</h1>

        <form method="POST" action="../../controllers/medecinController.php">

            <!-- ID médecin -->
            <input type="hidden" name="id" value="<?= $m['id'] ?>">

            <!-- USER ID -->
            <input type="hidden" name="user_id" value="<?= $m['user_id'] ?>">

            <input type="text" name="nom" value="<?= $m['nom'] ?>" required>
            <input type="text" name="prenom" value="<?= $m['prenom'] ?>" required>
            <input type="text" name="specialite" value="<?= $m['specialite'] ?>" required>

            <input type="email" name="email" value="<?= $m['email'] ?>" required>

            <button type="submit" name="update_medecin">Mettre à jour</button>
        </form>

    </body>
</html>
