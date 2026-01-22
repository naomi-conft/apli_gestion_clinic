<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Ajouter un patient</title>
        <link rel="stylesheet" href="/CLINOVA/public/css/style.css">
    </head>
    <body>
        <h2>Ajouter un patient</h2>

        <form method="POST" action="../../controllers/patientController.php">
            <input name="nom" placeholder="Nom" required><br>
            <input name="prenom" placeholder="Prénom" required><br>

            <select name="sexe">
                <option value="H">Homme</option>
                <option value="F">Femme</option>
            </select><br>

            <input type="date" name="date_naissance"><br>
            <input name="telephone" placeholder="Téléphone"><br>
            <input name="adresse" placeholder="Adresse"><br>
            <input name="groupe_sanguin" placeholder="Groupe sanguin"><br>

            <button type="submit" name="add_patient">Enregistrer</button>
        </form>
    </body>
</html>
