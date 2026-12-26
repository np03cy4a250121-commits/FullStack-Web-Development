<?php

require __DIR__ . '/connect.php';
require 'session_config.php';
require 'auth_check.php';


// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: index.php');
    exit;

}


// Get Resource ID
$resourceId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$resourceId || $resourceId < 1) {

    header('Location: index.php');
    exit;

}


// 1. Get the existing image filename
$stmt = $pdo->prepare(
    'SELECT ThumbnailFile
     FROM Resource
     WHERE ResourceID = :id'
);

$stmt->execute([
    'id' => $resourceId
]);

$resource = $stmt->fetch();


// Check whether resource exists
if (!$resource) {

    header('Location: index.php');
    exit;

}


// 2. Delete resource from database
$delete = $pdo->prepare(
    'DELETE FROM Resource
     WHERE ResourceID = :id'
);

$delete->execute([
    'id' => $resourceId
]);


// 3. Delete associated image from uploads folder
if (!empty($resource['ThumbnailFile'])) {

    $uploadDirectory = __DIR__ . '/uploads/';

    $filename = basename($resource['ThumbnailFile']);

    $imagePath = $uploadDirectory . $filename;

    if (is_file($imagePath)) {

        if (!unlink($imagePath)) {

            error_log('Could not delete image: ' . $filename);

        }

    }

}


// 4. Redirect to homepage
header('Location: index.php');
exit;

