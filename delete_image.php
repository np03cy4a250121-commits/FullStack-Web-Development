<?php

require __DIR__ . '/connect.php';
require 'session_config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Get resource ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get existing image filename
$stmt = $pdo->prepare(
    'SELECT ThumbnailFile FROM Resource WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    header('Location: index.php');
    exit;
}

// Remove image filename from database
$update = $pdo->prepare(
    'UPDATE Resource
     SET ThumbnailFile = NULL
     WHERE ResourceID = :id'
);

$update->execute(['id' => $id]);

// Delete image from uploads folder
if (!empty($resource['ThumbnailFile'])) {

    $filename = basename($resource['ThumbnailFile']);

    $imagePath = __DIR__ . '/uploads/' . $filename;

    if (is_file($imagePath)) {
        if (!unlink($imagePath)) {
            error_log('Could not delete image: ' . $filename);
        }
    }
}

// Return to Edit page
header('Location: edit.php?id=' . $id);
exit;
