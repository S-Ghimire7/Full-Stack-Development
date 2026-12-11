<?php
require_once 'connect.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'SELECT ImageURL FROM courses WHERE CourseID = ?'
    );
    $stmt->execute([$id]);

    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($course) {
        $delete = $pdo->prepare(
            'DELETE FROM courses WHERE CourseID = ?'
        );
        $delete->execute([$id]);

        deleteCourseImage($course['ImageURL']);
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
}

header('Location: index.php');
exit;
?>