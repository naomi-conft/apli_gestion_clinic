<!DOCTYPE html>
<html>
    <head>
        <title>Modifier Patient</title>
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
    </head>
    <body>
        <h2>Ajouter Médecin</h2>

        <form method="POST" action="../../controllers/medecinController.php">

            <input type="text" name="nom" placeholder="Nom" required>
            <input type="text" name="prenom" placeholder="Prénom" required>
            <input type="text" name="specialite" placeholder="Spécialité" required>

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>

            <button type="submit" name="add_medecin">Ajouter</button>
        </form>
    </body>
</html>
