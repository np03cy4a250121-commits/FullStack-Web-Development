<?php

require __DIR__ . '/connect.php';

$errors = [];

$title = '';
$description = '';
$type = '';
$link = '';
$courseId = '';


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


    // Validate title (VARCHAR 150)
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }


    // Validate resource type (VARCHAR 50)
    if (mb_strlen($type) > 50) {
        $errors[] = 'Resource type must not exceed 50 characters.';
    }


    // Validate resource link (VARCHAR 255)
    if (mb_strlen($link) > 255) {
        $errors[] = 'Resource link must not exceed 255 characters.';
    }


    // Validate course ID
    if ($courseId === false || $courseId < 1) {

        $errors[] = 'Please choose a valid course.';

    } else {

        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM Course WHERE CourseID = :id'
        );

        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }

    }


    // Insert resource if no errors
    if (!$errors) {

        $stmt = $pdo->prepare(
            'INSERT INTO Resource
            (CourseID, ResourceTitle, ResourceDescription,
             ResourceType, ResourceLink, ThumbnailFile)
            VALUES
            (:course, :title, :description, :type, :link, NULL)'
        );

        $stmt->execute([
            'course' => $courseId,
            'title' => $title,
            'description' => $description,
            'type' => $type,
            'link' => $link
        ]);

        header('Location: index.php');
        exit;

    }

}


// Get courses for dropdown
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

    <title>Add Resource - EduSpace</title>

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

                <h2>Add New Resource</h2>


                <?php if ($errors): ?>

                    <ul class="errors">

                        <?php foreach ($errors as $error): ?>

                            <li>
                                <?= htmlspecialchars($error) ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                <?php endif; ?>


                <form method="post">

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


                    <button type="submit">
                        Add Resource
                    </button>

                </form>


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
