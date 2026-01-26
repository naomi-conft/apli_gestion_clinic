<?php
require_once '../../classes/Medecin.php';
require_once '../partials/header.php';
$m = new Medecin();
$medecins = $m->getAll();
?>

<!DOCTYPE html>
    <html>
    <head>
        <title>Modifier Patient</title>
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
    </head>
    <body>
        <h2>Liste des médecins</h2>
        <a href="add.php">+ Ajouter</a>

        <table border="1">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Spécialité</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($medecins as $med): ?>
        <tr>
            <td><?= $med['nom'] ?></td>
            <td><?= $med['prenom'] ?></td>
            <td><?= $med['specialite'] ?></td>
            <td><?= $med['email'] ?></td>
            <td>
                <a href="edit.php?id=<?= $med['id'] ?>">Modifier</a>
                <a href="../../controllers/medecinController.php?delete=<?= $med['id'] ?>"
                onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </table>
    </body>
</html>
