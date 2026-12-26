<?php

require __DIR__ . '/connect.php';
require 'session_config.php';
require 'auth_check.php';

$errors = [];


// Get resource ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid resource ID.');
}


// Fetch existing resource
$stmt = $pdo->prepare(
    'SELECT * FROM Resource WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}


// Store existing values
$title = $resource['ResourceTitle'];
$description = $resource['ResourceDescription'] ?? '';
$type = $resource['ResourceType'] ?? '';
$link = $resource['ResourceLink'] ?? '';
$courseId = $resource['CourseID'];


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $link = trim($_POST['link'] ?? '');

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );


    // Validate title
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }


    // Validate resource type
    if (mb_strlen($type) > 50) {
        $errors[] = 'Resource type must not exceed 50 characters.';
    }


    // Validate resource link
    if (mb_strlen($link) > 255) {
        $errors[] = 'Resource link must not exceed 255 characters.';
    }


    // Validate course
    if ($courseId === false || $courseId < 1) {

        $errors[] = 'Please select a valid course.';

    } else {

        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM Course WHERE CourseID = :id'
        );

        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Selected course does not exist.';
        }
    }


    // Secure image upload settings
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;


    // Validate uploaded image
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

                $mime = null;
            }
        }
    }


    // Move uploaded image
    if (!$errors && $mime !== null) {

        $uploadDirectory = __DIR__ . '/uploads/';

        if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {

            $errors[] = 'The upload directory is unavailable.';

        } else {

            $thumbnailFile = bin2hex(random_bytes(16))
                . '.' . $allowed[$mime];

            $uploadedPath = $uploadDirectory . $thumbnailFile;

            if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {

                $errors[] = 'The image could not be saved.';

                $thumbnailFile = null;
                $uploadedPath = null;
            }
        }
    }


    // Update database
    if (!$errors) {

        try {

            $update = $pdo->prepare(
                'UPDATE Resource
                 SET CourseID = :course,
                     ResourceTitle = :title,
                     ResourceDescription = :description,
                     ResourceType = :type,
                     ResourceLink = :link,
                     ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE ResourceID = :id'
            );

            $update->execute([
                'course' => $courseId,
                'title' => $title,
                'description' => $description,
                'type' => $type,
                'link' => $link,
                'thumbnail' => $thumbnailFile,
                'id' => $id
            ]);


            // Delete old image after successful replacement
            if (
                $thumbnailFile !== null &&
                !empty($resource['ThumbnailFile'])
            ) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($resource['ThumbnailFile']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }


            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove new upload if database update fails
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be updated. Please try again.';
        }
    }
}


// Get available courses
$courses = $pdo->query(
    'SELECT CourseID, CourseName
     FROM Course
     ORDER BY CourseName'
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Resource - EduSpace</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>

    <h1>EduSpace</h1>

    <p>Your Gateway to Smart Learning</p>

</header>


<nav>

    <a href="index.php">Home</a>
    <a href="index.php#courses">Courses</a>
    <a href="index.php#materials">Study Materials</a>
    <a href="index.php#tutorials">Tutorials</a>
    <a href="index.php#announcements">Announcements</a>

</nav>


<main>

    <div class="content-area">

        <section>

            <h2>Edit Resource</h2>


            <?php if ($errors): ?>

                <ul class="errors">

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?= htmlspecialchars($error) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>


            <!-- Update Resource Form -->

            <form method="POST" enctype="multipart/form-data">

                <label for="title">Resource Title</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="150"
                    value="<?= htmlspecialchars($title) ?>"
                    required
                >


                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                ><?= htmlspecialchars($description) ?></textarea>


                <label for="type">Resource Type</label>

                <input
                    type="text"
                    id="type"
                    name="type"
                    maxlength="50"
                    value="<?= htmlspecialchars($type) ?>"
                >


                <label for="link">Resource Link</label>

                <input
                    type="url"
                    id="link"
                    name="link"
                    maxlength="255"
                    value="<?= htmlspecialchars($link) ?>"
                >


                <label for="course_id">Select Course</label>

                <select id="course_id" name="course_id" required>

                    <option value="">-- Choose a course --</option>

                    <?php foreach ($courses as $c): ?>

                        <option
                            value="<?= (int) $c['CourseID'] ?>"
                            <?= (string) $c['CourseID'] === (string) $courseId ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($c['CourseName']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>


                <!-- Current Image Display -->

                <?php if (!empty($resource['ThumbnailFile'])): ?>

                    <p><strong>Current Image:</strong></p>

                    <img
                        src="uploads/<?= rawurlencode(basename($resource['ThumbnailFile'])) ?>"
                        alt="Current resource image"
                        style="max-width: 200px; height: auto; display: block; margin-bottom: 10px;"
                    >

                <?php else: ?>

                    <p>No image uploaded.</p>

                <?php endif; ?>


                <!-- Replace Image -->

                <label for="file">
                    Upload or Replace Image (JPG, PNG or WEBP, maximum 2 MB)
                </label>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept="image/jpeg,image/png,image/webp"
                >


                <button type="submit">
                    Update Resource
                </button>

            </form>


            <!-- Separate Delete Image Form -->

            <?php if (!empty($resource['ThumbnailFile'])): ?>

                <form
                    action="delete_image.php"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this image?');"
                    style="margin-top: 10px;"
                >

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $id ?>"
                    >

                    <button type="submit">
                        Delete Image
                    </button>

                </form>

            <?php endif; ?>


            <p>
                <a href="index.php">Back to Home</a>
            </p>

        </section>

    </div>

</main>


<footer>

    <p>&copy; 2026 EduSpace. All Rights Reserved.</p>

    <p>Learn Today, Lead Tomorrow!</p>

</footer>

</body>
</html>
