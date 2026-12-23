<?php
require 'session_config.php';
require 'connect.php';
require 'blade.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        header('Location: products.php');
        exit;
    }
    $error = 'Wrong username or password.';
}

echo $blade->run('login', ['error' => $error]);
