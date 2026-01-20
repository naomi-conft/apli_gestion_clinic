<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: auth/login.php');
    exit;
}

echo "<h1>Bienvenue " . $_SESSION['user']['nom'] . "!</h1>";
echo "<p>Role : " . $_SESSION['user']['role'] . "</p>";
echo "<p><a href='auth/logout.php'>Déconnexion</a></p>";
