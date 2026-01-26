<?php
require_once '../../classes/Patient.php';
require_once '../partials/header.php';
$patient = new Patient();
if (isset($_GET['search'])) {
    $patients = $patient->search($_GET['search']);
} else {
    $patients = $patient->getAll();
}

?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Liste des patients</title>
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
    </head>
    <body>
        <h2>Liste des patients</h2>
        <form method="GET">
            <input name="search" placeholder="Rechercher patient">
            <button>🔍</button>
        </form>

        <a href="add.php">➕ Ajouter</a>

        <table border="1">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Sexe</th>
            <th>Date naissance</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            <th>Groupe sanguin</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($patients as $p): ?>
        <tr>
            <td><?= $p['nom'] ?></td>
            <td><?= $p['prenom'] ?></td>
            <td><?= $p['sexe'] ?></td>
            <td><?= $p['date_naissance'] ?></td>
            <td><?= $p['telephone'] ?></td>
            <td><?= $p['adresse'] ?></td>
            <td><?= $p['groupe_sanguin'] ?></td>
            <td>
                <a href="edit.php?id=<?= $p['id'] ?>">Edit✏️</a>
                <a href="../../controllers/patientController.php?delete=<?= $p['id'] ?>" 
                onclick="return confirm('Supprimer ce patient ?')">Delete❌</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </table>
    </body>
</html>

