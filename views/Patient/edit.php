<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../classes/Patient.php';

$patientObj = new Patient();

if (!isset($_GET['id'])) {
    echo "Aucun patient sélectionné !";
    exit;
}

$id = intval($_GET['id']);
$p = $patientObj->getById($id);

if (!$p) {
    echo "Patient non trouvé !";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier Patient</title>
    <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
</head>
<body>

<h1>Modifier Patient</h1>

<form method="POST" action="/CLINOVA/controllers/patientController.php">

    <!-- ID OBLIGATOIRE -->
    <input type="hidden" name="id" value="<?= $p['id'] ?>">

    <input type="text" name="nom" value="<?= $p['nom'] ?>" required>
    <input type="text" name="prenom" value="<?= $p['prenom'] ?>" required>

    <!-- SEXE OBLIGATOIRE -->
    <select name="sexe" required>
        <option value="H" <?= $p['sexe']=='H'?'selected':'' ?>>Homme</option>
        <option value="F" <?= $p['sexe']=='F'?'selected':'' ?>>Femme</option>
    </select>

    <input type="date" name="date_naissance" value="<?= $p['date_naissance'] ?>">
    <input type="text" name="telephone" value="<?= $p['telephone'] ?>">
    <input type="text" name="adresse" value="<?= $p['adresse'] ?>">
    <input type="text" name="groupe_sanguin" value="<?= $p['groupe_sanguin'] ?>">

    <button type="submit" name="update_patient">Mettre à jour</button>
</form>

</body>
</html>
