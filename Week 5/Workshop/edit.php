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
    'SELECT CourseID, Title, Description, ImageURL, LevelID
     FROM courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$levels = getLevels($pdo);

$validLevelIds = array_map(
    static fn($level) => (string)$level['LevelID'],
    $levels
);

$title = $record['Title'];
$description = $record['Description'];
$levelID = (string)$record['LevelID'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $levelID = trim($_POST['levelID'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be no more than 150 characters.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if ($levelID === '' || !in_array($levelID, $validLevelIds, true)) {
        $errors[] = 'Please select a valid learning level.';
    }

    $imageFile = null;

    if (!$errors) {
        $imageFile = uploadCourseImage($errors);
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET Title = :title,
                     Description = :description,
                     LevelID = :levelID,
                     ImageURL = COALESCE(:image, ImageURL)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'levelID' => (int)$levelID,
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['ImageURL'])) {
                removeCourseImage($record['ImageURL']);
            }

            header('Location: index.php#courses');
            exit;

        } catch (PDOException $e) {

            removeCourseImage($imageFile);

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
    <title>Edit Course | Learnora</title>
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

        <p class="eyebrow">UPDATE YOUR LEARNING PLAN</p>

        <h1>Edit Course</h1>

        <p>Change the course information below.</p>

    </div>

    <?php if ($errors): ?>

        <ul class="form-errors">

            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

    <form class="course-form"
          method="post"
          action="edit.php?id=<?= (int)$id ?>"
          enctype="multipart/form-data">

        <label for="title">Course Title</label>

        <input type="text"
               id="title"
               name="title"
               maxlength="150"
               value="<?= e($title) ?>"
               required>

        <label for="description">Description</label>

        <textarea id="description"
                  name="description"
                  rows="4"
                  required><?= e($description) ?></textarea>

        <label for="levelID">Learning Level</label>

        <select id="levelID" name="levelID" required>

            <option value="">Select a level</option>

            <?php foreach ($levels as $level): ?>

                <option value="<?= (int)$level['LevelID'] ?>"
                    <?= $levelID === (string)$level['LevelID'] ? 'selected' : '' ?>>

                    <?= e($level['LevelName']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <?php if (!empty($record['ImageURL'])): ?>

            <p class="current-image-label">
                Current course image:
            </p>

            <img class="current-image"
                 src="uploads/<?= rawurlencode(basename($record['ImageURL'])) ?>"
                 alt="Current course image">

        <?php endif; ?>

        <label for="file">
            New image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input type="file"
               id="file"
               name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit" class="primary-btn form-submit">
            Save Changes
        </button>

        <a href="index.php#courses" class="cancel-link">Cancel</a>

    </form>

</main>

<footer class="footer">

    <a href="index.php" class="logo">Learn<span>ora.</span></a>

    <p>
        © <?= date('Y') ?> Learnora. Created by Shlok Ghimire.
    </p>

</footer>

</body>
</html>