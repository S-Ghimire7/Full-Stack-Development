<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php#courses');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, ImageURL, LevelID, DurationWeeks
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
$duration = (string)$record['DurationWeeks'];

$errors = [];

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
                'UPDATE courses
                 SET Title = :title,
                     Description = :description,
                     LevelID = :levelID,
                     DurationWeeks = :duration,
                     ImageAlt = :imageAlt,
                     ImageURL = COALESCE(:image, ImageURL)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'levelID' => (int)$levelID,
                'duration' => (int)$duration,
                'imageAlt' => $title,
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

echo $blade->run('edit', compact('errors', 'title', 'description', 'duration', 'levelID', 'levels', 'record', 'id'));
