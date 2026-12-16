<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Learnora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="nav-container">
        <a href="index.php" class="logo">Learn<span>ora.</span></a>
        <nav>
            <a href="index.php#home">Home</a>
            <a href="index.php#courses">Courses</a>
            <a href="index.php#resources">Resources</a>
            <a href="index.php#media">Media</a>
            <a href="index.php#about">About</a>
        </nav>
        <a href="register.php" class="header-btn">Register</a>
    </div>
</header>
<main class="form-page">
    <div class="form-heading">
        <p class="eyebrow">WELCOME BACK</p>
        <h1>Login</h1>
        <p>Sign in to manage your Learnora courses.</p>
    </div>
    <?php if ($error !== ''): ?>
        <ul class="form-errors"><li><?= e($error) ?></li></ul>
    <?php endif; ?>
    <form class="course-form" method="post" action="login.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               value="<?= e($username) ?>" autocomplete="username" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               autocomplete="current-password" required>
        <button type="submit" class="primary-btn form-submit">Login</button>
        <a href="register.php" class="cancel-link">Don't have an account? Register</a>
    </form>
</main>
<footer class="footer">
    <a href="index.php" class="logo">Learn<span>ora.</span></a>
    <p>© <?= date('Y') ?> Learnora. Created by Shlok Ghimire.</p>
</footer>
</body>
</html>
