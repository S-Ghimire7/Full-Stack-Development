<?php
require_once 'connect.php';
require_once 'functions.php';

$errors = [];
$title = '';
$description = '';
$imageURL = '';
$imageAlt = '';
$durationWeeks = '';
$levelID = '';

// Get actual VARCHAR limits
$stmt = $pdo->query("
    SELECT COLUMN_NAME, CHARACTER_MAXIMUM_LENGTH
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'courses'
    AND COLUMN_NAME IN ('Title', 'Description', 'ImageURL', 'ImageAlt')
");
$limits = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Get levels
$levels = $pdo->query(
    'SELECT LevelID, LevelName FROM levels ORDER BY LevelID'
)->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['Title'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $imageURL = trim($_POST['ImageURL'] ?? '');
    $imageAlt = trim($_POST['ImageAlt'] ?? '');
    $durationWeeks = trim($_POST['DurationWeeks'] ?? '');
    $levelID = trim($_POST['LevelID'] ?? '');

    $textLength = function ($value) {
        return function_exists('mb_strlen')
            ? mb_strlen($value, 'UTF-8')
            : strlen($value);
    };

    // Validate title
    if ($title === '') {
        $errors[] = 'Course title is required.';
    } elseif (isset($limits['Title']) && $textLength($title) > $limits['Title']) {
        $errors[] = 'Course title exceeds the allowed length.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Course description is required.';
    } elseif (isset($limits['Description']) && $textLength($description) > $limits['Description']) {
        $errors[] = 'Course description exceeds the allowed length.';
    }

    // Validate image URL
    if (isset($limits['ImageURL']) && $textLength($imageURL) > $limits['ImageURL']) {
        $errors[] = 'Image URL exceeds the allowed length.';
    }

    // Validate image alt text
    if ($imageAlt === '') {
        $errors[] = 'Image alt text is required.';
    } elseif (isset($limits['ImageAlt']) && $textLength($imageAlt) > $limits['ImageAlt']) {
        $errors[] = 'Image alt text exceeds the allowed length.';
    }

    // Validate duration weeks
    if (!preg_match('/^[1-9][0-9]*$/', $durationWeeks) ||
        filter_var($durationWeeks, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Duration must be a positive whole number of weeks.';
    }

    // Validate level ID
    if (!preg_match('/^[1-9][0-9]*$/', $levelID) ||
        filter_var($levelID, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Please select a valid Level ID.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM levels WHERE LevelID = ?'
        );
        $check->execute([(int) $levelID]);

        if (!$check->fetchColumn()) {
            $errors[] = 'The selected Level ID does not exist.';
        }
    }

    // Insert course
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO courses
            (Title, Description, ImageURL, ImageAlt, DurationWeeks, LevelID)
            VALUES (?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $title,
            $description,
            $imageURL,
            $imageAlt,
            (int) $durationWeeks,
            (int) $levelID
        ]);

        header('Location: index.php');
        exit;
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
    <main class="section">
        <div class="section-heading">
            <span class="tag">LEARN AND GROW</span>
            <h2>Add a New Course</h2>
            <p>Enter the details below to add a new course to Learnora.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="form-errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add.php" class="course-form">

            <label for="Title">Course Title</label>
            <input
                type="text"
                id="Title"
                name="Title"
                value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="Description">Course Description</label>
            <textarea
                id="Description"
                name="Description"
                rows="5"
                placeholder="Enter course description..."
                required
            ><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="ImageURL">Image URL</label>
            <input
                type="text"
                id="ImageURL"
                name="ImageURL"
                value="<?= htmlspecialchars($imageURL, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="ImageAlt">Image Alt Text</label>
            <input
                type="text"
                id="ImageAlt"
                name="ImageAlt"
                placeholder="Describe the course image..."
                value="<?= htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="DurationWeeks">Duration (Weeks)</label>
            <input
                type="number"
                id="DurationWeeks"
                name="DurationWeeks"
                min="1"
                step="1"
                placeholder="Example: 8"
                value="<?= htmlspecialchars($durationWeeks, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="LevelID">Level ID</label>
            <select name="LevelID" id="LevelID" required>
                <option value="">Select a Level ID</option>

                <?php foreach ($levels as $level): ?>
                    <option
                        value="<?= (int) $level['LevelID'] ?>"
                        <?= (string) $levelID === (string) $level['LevelID'] ? 'selected' : '' ?>
                    >
                        <?= (int) $level['LevelID'] ?> - <?= htmlspecialchars($level['LevelName'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn">Add Course +</button>
            <a href="index.php" class="btn">Cancel</a>

        </form>
    </main>
</body>
</html>
