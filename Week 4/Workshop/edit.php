<?php
require_once 'connect.php';
require_once 'functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT * FROM courses WHERE CourseID = ?'
);
$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    header('Location: index.php');
    exit;
}

$levelStmt = $pdo->query(
    'SELECT LevelID, LevelName FROM levels ORDER BY LevelID'
);
$levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);

$errors = [];

$title = $course['Title'];
$description = $course['Description'];
$durationWeeks = $course['DurationWeeks'];
$levelID = $course['LevelID'];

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

    $newImage = null;

    if (!$errors) {
        try {
            $newImage = uploadCourseImage($_FILES['file'] ?? null);

            $imageToSave = $newImage ?? $course['ImageURL'];

            $update = $pdo->prepare(
                'UPDATE courses
                 SET Title = :title,
                     Description = :description,
                     ImageURL = :image,
                     DurationWeeks = :duration,
                     LevelID = :level
                 WHERE CourseID = :id'
            );

            $update->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageToSave,
                'duration' => (int)$durationWeeks,
                'level' => (int)$levelID,
                'id' => $id
            ]);

            if ($newImage !== null && !empty($course['ImageURL'])) {
                deleteCourseImage($course['ImageURL']);
            }

            header('Location: index.php');
            exit;

        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();

        } catch (PDOException $e) {
            if ($newImage !== null) {
                deleteCourseImage($newImage);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | Learnora</title>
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
    <h1>Edit Course</h1>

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

        <?php if (!empty($course['ImageURL'])): ?>
            <p>Current Image:</p>
            <img
                src="uploads/<?= htmlspecialchars($course['ImageURL']) ?>"
                alt="<?= htmlspecialchars($course['Title']) ?>"
                class="current-image"
            >
        <?php endif; ?>

        <label for="file">Choose a replacement image (optional)</label>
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
            value="<?= htmlspecialchars((string)$durationWeeks) ?>"
            required
        >

        <label for="levelID">Course Level</label>
        <select id="levelID" name="levelID" required>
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

        <button type="submit" class="btn">Update Course</button>
        <a href="index.php" class="cancel-btn">Cancel</a>
    </form>
</main>

</body>
</html>