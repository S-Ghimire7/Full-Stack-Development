<?php
function formatDuration($weeks) {
    return $weeks == 1 ? "1 week" : $weeks . " weeks";
}

function uploadCourseImage($file) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("The image upload failed.");
    }

    $maxSize = 2 * 1024 * 1024;

    if ($file['size'] > $maxSize) {
        throw new RuntimeException("Image must be 2 MB or smaller.");
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        throw new RuntimeException("Only JPG, PNG and WEBP images are allowed.");
    }

    if (getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException("The uploaded file is not a valid image.");
    }

    $uploadDirectory = __DIR__ . '/uploads/';

    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0755, true);
    }

    if (!is_writable($uploadDirectory)) {
        throw new RuntimeException("The uploads folder is not writable.");
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $destination = $uploadDirectory . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException("The image could not be saved.");
    }

    return $filename;
}

function deleteCourseImage($filename) {
    if (empty($filename)) {
        return;
    }

    $path = __DIR__ . '/uploads/' . basename($filename);

    if (is_file($path)) {
        unlink($path);
    }
}
?>