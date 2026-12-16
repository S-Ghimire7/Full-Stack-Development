<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php#courses');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, ImageURL
     FROM courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $del = $pdo->prepare(
            'DELETE FROM courses WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);

        removeCourseImage($record['ImageURL']);

        header('Location: index.php#courses');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This course could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | Learnora</title>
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
            <a href="logout.php">Logout</a>
        </nav>

        <a href="index.php#courses" class="header-btn">
            Back to Courses
        </a>

    </div>

</header>

<main class="form-page">

    <div class="form-heading">

        <p class="eyebrow">MANAGE YOUR COURSES</p>

        <h1>Delete Course</h1>

    </div>

    <?php if ($error !== ''): ?>

        <p class="form-errors"><?= e($error) ?></p>

    <?php endif; ?>

    <div class="delete-confirm">

        <p>
            Are you sure you want to delete
            <strong><?= e($record['Title']) ?></strong>?
        </p>

        <p>
            This will also remove the course image from the uploads folder.
        </p>

        <form method="post">

            <button type="submit" class="delete-btn">
                Yes, delete
            </button>

            <a href="index.php#courses" class="cancel-link">
                Cancel
            </a>

        </form>

    </div>

</main>

<footer class="footer">

    <a href="index.php" class="logo">Learn<span>ora.</span></a>

    <p>
        © <?= date('Y') ?> Learnora. Created by Shlok Ghimire.
    </p>

</footer>

</body>
</html>