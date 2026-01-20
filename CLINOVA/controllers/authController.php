<?php
session_start();
require_once '../classes/User.php';

$userModel = new User();

if (isset($_POST['login'])) {
    $user = $userModel->login($_POST['email'], $_POST['password']);

    if ($user) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'role' => $user['role']
        ];
        header('Location: ../views/dashboard.php'); // page après login
        exit;
    } else {
        header('Location: ../views/auth/login.php?error=1');
        exit;
    }
}
