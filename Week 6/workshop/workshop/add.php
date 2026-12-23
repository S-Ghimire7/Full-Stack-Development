<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';

$errors = [];
$title = '';
$description = '';
$levelID = '';
$duration = '';

$levels = getLevels($pdo);

$validLevelIds = array_map(
    static fn($level) => (string)$level['LevelID'],
    $levels
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $levelID = trim($_POST['levelID'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be no more than 150 characters.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if ($levelID === '' || !in_array($levelID, $validLevelIds, true)) {
        $errors[] = 'Please select a valid learning level.';
    }

    if (filter_var($duration, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 104]]) === false) {
        $errors[] = 'Duration must be a whole number from 1 to 104 weeks.';
    }

    $imageFile = null;

    if (!$errors) {
        $imageFile = uploadCourseImage($errors);
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO courses (Title, Description, ImageURL, ImageAlt, LevelID, DurationWeeks)
                 VALUES (:title, :description, :image, :imageAlt, :levelID, :duration)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'levelID' => (int)$levelID,
                'duration' => (int)$duration,
                'imageAlt' => $title,
            ]);

            header('Location: index.php#courses');
            exit;

        } catch (PDOException $e) {

            removeCourseImage($imageFile);

            error_log($e->getMessage());

            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

echo $blade->run('add', compact('errors', 'title', 'description', 'duration', 'levelID', 'levels'));
