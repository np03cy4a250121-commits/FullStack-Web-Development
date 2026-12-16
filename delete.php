<?php

require __DIR__ . '/connect.php';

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

// Delete resource from database
$stmt = $pdo->prepare(
    'DELETE FROM Resource WHERE ResourceID = :id'
);

$stmt->execute([
    'id' => $resourceId
]);

// Redirect to homepage
header('Location: index.php');
exit;
