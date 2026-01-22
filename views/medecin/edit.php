<?php
session_start();

// Sécurité : seulement admin / secrétaire
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin','secretaire'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../../classes/Medecin.php';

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
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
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
