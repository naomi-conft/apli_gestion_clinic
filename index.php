<?php
require_once 'classes/Auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (Auth::login($_POST['email'], $_POST['password'])) {
        header('Location: dashboard.php');
    } else {
        echo "Email ou mot de passe incorrect";
    }
} else {
    require 'views/auth/login.php';
}
