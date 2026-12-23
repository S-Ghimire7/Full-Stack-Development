<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, username, password FROM users WHERE username = ?'
    );
    $stmt->execute([$username]);
    $userRecord = $stmt->fetch();

    if ($userRecord && password_verify($password, $userRecord['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userRecord['id'];
        $_SESSION['username'] = $userRecord['username'];
        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}

echo $blade->run('login', compact('error', 'username'));
