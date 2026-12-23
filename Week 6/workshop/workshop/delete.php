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

echo $blade->run('delete', compact('error', 'record'));
