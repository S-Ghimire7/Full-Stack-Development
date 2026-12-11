<?php
require_once 'connect.php';
require_once 'functions.php';

$errors = [];

$title = '';
$description = '';
$durationWeeks = '';
$levelID = '';

$levelStmt = $pdo->query(
    'SELECT LevelID, LevelName FROM levels ORDER BY LevelID'
);
$levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $durationWeeks = trim($_POST['durationWeeks'] ?? '');
    $levelID = trim($_POST['levelID'] ?? '');

    if ($title === '') {
        $errors[] = 'Course title is required.';
    }

    if ($description === '') {
        $errors[] = 'Course description is required.';
    }

    if (!filter_var($durationWeeks, FILTER_VALIDATE_INT) ||
        (int)$durationWeeks < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    if (!filter_var($levelID, FILTER_VALIDATE_INT) ||
        !in_array((int)$levelID, array_column($levels, 'LevelID'))) {
        $errors[] = 'Please select a valid course level.';
    }

    $imageFile = null;

    if (!$errors) {
        try {
            $imageFile = uploadCourseImage($_FILES['file'] ?? null);

            $stmt = $pdo->prepare(
                'INSERT INTO courses
                (Title, Description, ImageURL, DurationWeeks, LevelID)
                VALUES (:title, :description, :image, :duration, :level)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'duration' => (int)$durationWeeks,
                'level' => (int)$levelID
            ]);

            header('Location: index.php');
            exit;

        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();

        } catch (PDOException $e) {
            if ($imageFile !== null) {
                deleteCourseImage($imageFile);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | Learnora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">Learnora</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#courses">Courses</a>
        <a href="index.php#about">About</a>
    </nav>
</header>

<main class="form-page">
    <h1>Add a New Course</h1>

    <?php if ($errors): ?>
        <div class="form-errors">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="course-form">

        <label for="title">Course Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
            required
        >

        <label for="description">Course Description</label>
        <textarea
            id="description"
            name="description"
            rows="5"
            required
        ><?= htmlspecialchars($description) ?></textarea>

        <label for="file">Course Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <label for="durationWeeks">Duration (Weeks)</label>
        <input
            type="number"
            id="durationWeeks"
            name="durationWeeks"
            min="1"
            value="<?= htmlspecialchars($durationWeeks) ?>"
            required
        >

        <label for="levelID">Course Level</label>
        <select id="levelID" name="levelID" required>
            <option value="">Select a level</option>

            <?php foreach ($levels as $level): ?>
                <option
                    value="<?= (int)$level['LevelID'] ?>"
                    <?= $levelID == $level['LevelID'] ? 'selected' : '' ?>
                >
                    <?= (int)$level['LevelID'] ?> -
                    <?= htmlspecialchars($level['LevelName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Add Course</button>
        <a href="index.php" class="cancel-btn">Cancel</a>
    </form>
</main>

</body>
</html>