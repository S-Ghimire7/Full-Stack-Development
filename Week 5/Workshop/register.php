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

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (mb_strlen($username) > 50) {
        $error = 'Username must be no more than 50 characters.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO users (username, password) VALUES (?, ?)'
                );
                $stmt->execute([$username, $hash]);
                header('Location: login.php');
                exit;
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                $error = 'Your account could not be created. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Learnora</title>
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
        <a href="login.php" class="header-btn">Login</a>
    </div>
</header>
<main class="form-page">
    <div class="form-heading">
        <p class="eyebrow">JOIN LEARNORA</p>
        <h1>Create an Account</h1>
        <p>Register to manage your learning courses.</p>
    </div>
    <?php if ($error !== ''): ?>
        <ul class="form-errors"><li><?= e($error) ?></li></ul>
    <?php endif; ?>
    <form class="course-form" method="post" action="register.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50"
               value="<?= e($username) ?>" autocomplete="username" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               autocomplete="new-password" minlength="8" required>
        <button type="submit" class="primary-btn form-submit">Register</button>
        <a href="login.php" class="cancel-link">Already have an account? Login</a>
    </form>
</main>
<footer class="footer">
    <a href="index.php" class="logo">Learn<span>ora.</span></a>
    <p>© <?= date('Y') ?> Learnora. Created by Shlok Ghimire.</p>
</footer>
</body>
</html>
