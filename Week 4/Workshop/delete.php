<?php
require_once 'connect.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    if ($id > 0) {
        $stmt = $pdo->prepare('DELETE FROM courses WHERE CourseID = ?');
        $stmt->execute([$id]);
    }

    header('Location: index.php');
    exit;
}

header('Location: index.php');
exit;

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ThumbnailFile FROM Resource
     WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare(
            'DELETE FROM Resource WHERE ResourceID = :id'
        );
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}
?>
<!-- Your normal header and navigation, then: -->
<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<p>Are you sure you want to delete
   <strong><?= htmlspecialchars($resource['Title']) ?></strong>?</p>
<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>

