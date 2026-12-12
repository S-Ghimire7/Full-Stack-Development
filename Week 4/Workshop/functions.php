<?php

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function getLevels(PDO $pdo): array
{
    $stmt = $pdo->prepare(
        'SELECT LevelID, LevelName FROM levels ORDER BY LevelID'
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

function uploadCourseImage(array &$errors): ?string
{
    $file = $_FILES['file'] ?? null;

    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'The uploaded file is not valid.';
        return null;
    }

    if ($file['size'] > $maxSize) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }

    $uploadDir = __DIR__ . '/uploads';

    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
        $errors[] = 'The uploads folder is missing or is not writable.';
        return null;
    }

    $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $imagePath = $uploadDir . '/' . $imageFile;

    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $imageFile;
}

function removeCourseImage(?string $filename): void
{
    if (empty($filename)) {
        return;
    }

    $path = __DIR__ . '/uploads/' . basename($filename);

    if (is_file($path)) {
        unlink($path);
    }
}
