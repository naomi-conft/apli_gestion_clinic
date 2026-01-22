<!DOCTYPE html>
<html>
<head>
    <title>Connexion - Clinique</title>
    <link rel="stylesheet" href="/CLINOVA/public/css/style.css">

</head>
<body>

<h2>Connexion</h2>

<!-- Formulaire pointant vers le controller -->
<form method="POST" action="../../controllers/authController.php">

    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br><br>

    <button type="submit" name="login">Se connecter</button>
</form>

<!-- Affichage d’erreur si login incorrect -->
<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">Email ou mot de passe incorrect</p>
<?php endif; ?>

</body>
</html>
