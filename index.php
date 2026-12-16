
<?php

// ======================================
// DATABASE CONNECTION
// ======================================

require __DIR__ . '/connect.php';
require_once __DIR__ . '/function.php';


// ======================================
// 1. FETCH COURSES FROM DATABASE
// ======================================

$stmt = $pdo->prepare(
    'SELECT
        CourseID,
        CourseName,
        CourseDescription,
        CourseImage,
        DurationWeeks,
        ImageAlt
     FROM Course
     ORDER BY CourseID DESC'
);

$stmt->execute();

$courses = $stmt->fetchAll();


// ======================================
// 2. FETCH RESOURCES FROM DATABASE
// ======================================

$stmt = $pdo->prepare(
    'SELECT
        r.ResourceID,
        r.CourseID,
        r.ResourceTitle AS Title,
        r.ResourceDescription AS Description,
        r.ResourceType,
        r.ResourceLink,
        r.ThumbnailFile,
        c.CourseName
     FROM Resource r
     INNER JOIN Course c
        ON r.CourseID = c.CourseID
     ORDER BY r.ResourceID DESC'
);

$stmt->execute();

$resources = $stmt->fetchAll();


// ======================================
// 3. CALCULATE TOTAL STUDY WEEKS
// ======================================

$totalWeeks = 0;

foreach ($courses as $course) {

    $totalWeeks += (int) ($course['DurationWeeks'] ?? 0);

}


// ======================================
// 4. COURSE SUMMARIES
// ======================================

$courseSummaries = [];

foreach ($courses as $course) {

    $duration = (int) ($course['DurationWeeks'] ?? 0);

    $courseSummaries[] =
        $course['CourseName'] . ' - ' .
        formatDuration($duration);

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EduSpace - Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">

</head>


<body>


<!-- ======================================
     HEADER
====================================== -->

<header>

    <h1>EduSpace</h1>

    <p>Your Gateway to Smart Learning</p>

</header>


<!-- ======================================
     NAVIGATION
====================================== -->

<nav>

    <a href="#home">Home</a>

    <a href="#courses">Courses</a>

    <a href="#materials">Study Materials</a>

    <a href="#resource-management">Manage Resources</a>

    <a href="#tutorials">Tutorials</a>

    <a href="#announcements">Announcements</a>

</nav>


<!-- ======================================
     MAIN CONTENT
====================================== -->

<main>

    <div class="content-area">


        <!-- HOME SECTION -->

        <section id="home" class="welcome">

            <h2>Welcome to EduSpace!</h2>

            <p>
                Your journey towards better learning starts here.
                Explore courses, download study materials and
                improve your skills.
            </p>

        </section>



        <!-- ======================================
             RESOURCE MANAGEMENT
        ====================================== -->

        <section id="resource-management">

            <h2>Manage Study Resources</h2>

            <p>
                Add new resources and manage your existing
                learning materials.
            </p>


            <!-- ADD RESOURCE BUTTON -->

            <p>

                <a href="add.php">
                    + Add New Resource
                </a>

            </p>


            <h3>Existing Resources</h3>


            <?php if (empty($resources)): ?>

                <p>No resources available.</p>

            <?php else: ?>

                <table>

                    <thead>

                        <tr>

                            <th>Resource Title</th>

                            <th>Course</th>

                            <th>Resource Type</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach ($resources as $row): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($row['Title']) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars($row['CourseName']) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars($row['ResourceType'] ?? '') ?>
                                </td>


                                <td>

                                    <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">
                                        Edit / Update
                                    </a>
                                    <form action="delete.php" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this resource?');">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $row['ResourceID'] ?>"
                                        >

                                        <button type="submit">Delete</button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        </section>



        <!-- ======================================
             POPULAR COURSES
        ====================================== -->

        <section id="courses">

            <h2>Popular Courses</h2>


            <div class="course-container">


                <?php if (empty($courses)): ?>

                    <p>No courses found.</p>

                <?php endif; ?>


                <?php foreach ($courses as $course): ?>

                    <article class="course-card">


                        <?php if (!empty($course['CourseImage'])): ?>

                            <img
                                src="<?= htmlspecialchars($course['CourseImage']) ?>"
                                alt="<?= htmlspecialchars($course['ImageAlt'] ?? $course['CourseName']) ?>"
                            >

                        <?php else: ?>

                            <img
                                src="images/placeholder.png"
                                alt="Course image unavailable"
                            >

                        <?php endif; ?>


                        <h3>
                            <?= htmlspecialchars($course['CourseName']) ?>
                        </h3>


                        <p>
                            <?= htmlspecialchars($course['CourseDescription'] ?? '') ?>
                        </p>


                        <span>
                            <?= htmlspecialchars(formatDuration((int) ($course['DurationWeeks'] ?? 0))) ?>
                        </span>


                        <a href="#materials">
                            Explore Course
                        </a>


                    </article>

                <?php endforeach; ?>


            </div>

        </section>



        <!-- ======================================
             COURSE AT A GLANCE
        ====================================== -->

        <section id="course-glance">

            <h2>Course at a Glance</h2>


            <ul>

                <?php if (empty($courseSummaries)): ?>

                    <li>No course information available.</li>

                <?php endif; ?>


                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= htmlspecialchars($summary) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>



        <!-- ======================================
             TOTAL STUDY TIME
        ====================================== -->

        <section id="total-study-time">

            <h2>Total Study Time</h2>

            <p>

                Total study time:

                <?= htmlspecialchars(formatDuration($totalWeeks)) ?>

            </p>

        </section>



        <!-- ======================================
             STUDY MATERIALS
        ====================================== -->

        <section id="materials">

            <h2>Study Materials</h2>


            <div class="course-container">


                <?php if (empty($resources)): ?>

                    <p>No study materials found.</p>

                <?php endif; ?>


                <?php foreach ($resources as $row): ?>

                    <article class="course-card">


                        <?php if (!empty($row['ThumbnailFile'])): ?>

                            <img
                                src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                                alt="<?= htmlspecialchars($row['Title']) ?>"
                            >

                        <?php else: ?>

                            <img
                                src="images/placeholder.png"
                                alt=""
                            >

                        <?php endif; ?>


                        <h3>
                            <?= htmlspecialchars($row['Title']) ?>
                        </h3>


                        <p>
                            <?= htmlspecialchars($row['Description'] ?? '') ?>
                        </p>


                        <span>
                            <?= htmlspecialchars($row['CourseName']) ?>
                        </span>


                        <p>
                            <?= htmlspecialchars($row['ResourceType'] ?? '') ?>
                        </p>


                        <?php if (!empty($row['ResourceLink'])): ?>

                            <a
                                href="<?= htmlspecialchars($row['ResourceLink']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Explore Resource
                            </a>

                        <?php endif; ?>


                    </article>

                <?php endforeach; ?>


            </div>

        </section>



        <!-- ======================================
             TUTORIALS
        ====================================== -->

        <section id="tutorials">

            <h2>Learning Tutorials</h2>


            <figure>

                <img
                    class="tutorial-image"
                    src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900"
                    alt="Laptop displaying web development code"
                >

                <figcaption>
                    Learn programming through practical tutorials.
                </figcaption>

            </figure>


            <h3>Introduction to Web Development</h3>


            <video controls width="100%">

                <source
                    src="https://www.w3schools.com/html/mov_bbb.mp4"
                    type="video/mp4"
                >

                Your browser does not support video.

            </video>


            <h3>Audio Learning</h3>


            <audio controls>

                <source
                    src="https://www.w3schools.com/html/horse.mp3"
                    type="audio/mpeg"
                >

                Your browser does not support audio.

            </audio>


        </section>



        <!-- ======================================
             ANNOUNCEMENTS
        ====================================== -->

        <section id="announcements">

            <h2>Latest Announcements</h2>


            <article>

                <h3>New Learning Resources Available</h3>

                <p>
                    Explore our newly added programming tutorials.
                </p>

            </article>


            <article>

                <h3>Upcoming Study Sessions</h3>

                <p>
                    Prepare for your upcoming assessments with EduSpace.
                </p>

            </article>


        </section>


    </div>



    <!-- ======================================
         SIDEBAR
    ====================================== -->

    <aside>

        <h2>Quick Information</h2>


        <h3>Study Tips</h3>

        <ul>

            <li>Make a daily study plan.</li>

            <li>Practice coding regularly.</li>

            <li>Take short breaks.</li>

            <li>Revise your notes.</li>

        </ul>


        <h3>Useful Websites</h3>

        <ul>

            <li>
                <a href="https://www.w3schools.com/">
                    W3Schools
                </a>
            </li>


            <li>
                <a href="https://www.coursera.org/">
                    Coursera
                </a>
            </li>


            <li>
                <a href="https://www.khanacademy.org/">
                    Khan Academy
                </a>
            </li>

        </ul>


    </aside>


</main>



<!-- ======================================
     FOOTER
====================================== -->

<footer>

    <p>
        &copy; 2026 EduSpace. All Rights Reserved.
    </p>

    <p>
        Learn Today, Lead Tomorrow!
    </p>

</footer>


</body>

</html>
