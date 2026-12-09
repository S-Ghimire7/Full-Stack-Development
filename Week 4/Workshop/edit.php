<?php
require_once 'connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid course ID.');
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare('SELECT * FROM courses WHERE CourseID = ?');
$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die('Course not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['Title'] ?? '');
    $imageURL = trim($_POST['ImageURL'] ?? '');
    $levelID = $_POST['LevelID'] ?? '';

    if ($title === '' || !is_numeric($levelID)) {
        die('Please enter a title and select a valid level.');
    }

    $stmt = $pdo->prepare(
        'UPDATE courses SET Title = ?, ImageURL = ?, LevelID = ? WHERE CourseID = ?'
    );
    $stmt->execute([$title, $imageURL, (int) $levelID, $id]);

    header('Location: index.php');
    exit;
}

$levels = $pdo->query('SELECT * FROM levels')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>

    <form method="POST">
        <label>Course Title</label>
        <input type="text" name="Title" value="<?= htmlspecialchars($course['Title']) ?>" required>

        <label>Image URL</label>
        <input type="text" name="ImageURL" value="<?= htmlspecialchars($course['ImageURL'] ?? '') ?>">

        <label>Level</label>
        <select name="LevelID" required>
            <?php foreach ($levels as $level): ?>
                <option value="<?= (int) $level['LevelID'] ?>"
                    <?= $level['LevelID'] == $course['LevelID'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($level['LevelName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Update Course</button>
    </form>

    <a href="index.php">Back to Courses</a>
</body>
</html>