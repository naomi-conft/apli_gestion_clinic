<?php
session_start();
require_once '../classes/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/auth/login.php');
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$pdo = Database::getInstance();

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user'] = [
        'id' => $user['id'],
        'nom' => $user['nom'],
        'email' => $user['email'],
        'role' => $user['role']
    ];

    // 🔁 REDIRECTION CORRECTE
    if ($user['role'] === 'admin') {
        header('Location: ../views/dashboard_admin.php');
    } elseif ($user['role'] === 'medecin') {
        header('Location: ../views/dashboard_medecin.php');
    } else {
        header('Location: ../views/dashboard_secretaire.php');
    }
    exit;

} else {
    header('Location: ../views/auth/login.php?error=1');
    exit;
}
