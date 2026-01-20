<form method="POST" action="../../controllers/patientController.php">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">

    <input name="nom" value="<?= $p['nom'] ?>" required><br>
    <input name="prenom" value="<?= $p['prenom'] ?>" required><br>

    <select name="sexe">
        <option value="H" <?= $p['sexe']=='H'?'selected':'' ?>>Homme</option>
        <option value="F" <?= $p['sexe']=='F'?'selected':'' ?>>Femme</option>
    </select><br>

    <input type="date" name="date_naissance" value="<?= $p['date_naissance'] ?>"><br>

    <input name="telephone" value="<?= $p['telephone'] ?>"><br>
    <input name="adresse" value="<?= $p['adresse'] ?>"><br>
    <input name="groupe_sanguin" value="<?= $p['groupe_sanguin'] ?>"><br>

    <button name="update_patient">Mettre à jour</button>
</form>
