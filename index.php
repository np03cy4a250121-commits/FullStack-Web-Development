<?php

require_once 'function.php';

// Testing require_once a second time
require_once 'function.php';



$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and website development.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500",
        "alt" => "Student learning web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],

    [
        "title" => "Computer Science",
        "description" => "Understand programming and computer systems.",
        "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?w=500",
        "alt" => "Computer technology and electronics",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],
        "link" => "https://www.geeksforgeeks.org/"
    ],

    [
        "title" => "Programming",
        "description" => "Develop your coding and problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?w=500",
        "alt" => "Programming code on computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.python.org/about/gettingstarted/"
    ]

];



// Get beginner courses
$beginnerCourses = getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);

// Get course summaries
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study weeks
$totalWeeks = getTotalWeeks($featuredCourses);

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


    <!-- HEADER -->

    <header>

        <h1>EduSpace</h1>

        <p>Your Gateway to Smart Learning</p>

    </header>


    <!-- NAVIGATION -->

    <nav>

        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#materials">Study Materials</a>
        <a href="#tutorials">Tutorials</a>
        <a href="#announcements">Announcements</a>

    </nav>


    <!-- MAIN CONTENT -->

    <main>

        <div class="content-area">


            <!-- HOME -->

            <section id="home" class="welcome">

                <h2>Welcome to EduSpace!</h2>

                <p>
                    Your journey towards better learning starts here.
                    Explore courses, download study materials and
                    improve your skills.
                </p>

            </section>


            <!-- POPULAR COURSES -->

            <section id="courses">

                <h2>Popular Courses</h2>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= $course["image"] ?>"
                                alt="<?= $course["alt"] ?>"
                            >

                            <h3><?= $course["title"] ?></h3>

                            <p>
                                <?= $course["description"] ?>
                            </p>

                            <span>
                                <?= $course["category"]["Level"] ?>
                            </span>

                            <a href="<?= $course["link"] ?>">
                                Explore Course
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- TASK 3.1: BEGINNER COURSES -->

            <section id="beginner-courses">

                <h2>Beginner Courses</h2>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= $course["image"] ?>"
                                alt="<?= $course["alt"] ?>"
                            >

                            <h3><?= $course["title"] ?></h3>

                            <p>
                                <?= $course["description"] ?>
                            </p>

                            <span>
                                <?= $course["category"]["Level"] ?>
                            </span>

                            <a href="<?= $course["link"] ?>">
                                Explore Course
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- TASK 3.2: COURSE AT A GLANCE -->

            <section id="course-glance">

                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?= $summary ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <!-- TASK 3.3: TOTAL STUDY TIME -->

            <section id="total-study-time">

                <h2>Total Study Time</h2>

                <p>
                    Total study time:
                    <?= formatDuration($totalWeeks) ?>
                </p>

            </section>


            <!-- STUDY MATERIALS -->

            <section id="materials">

                <h2>Study Materials</h2>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/html/">
                            HTML Notes and Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/css/">
                            CSS Learning Resources
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/python/">
                            Python Programming
                        </a>
                    </li>

                    <li>
                        <a href="https://www.geeksforgeeks.org/dbms/">
                            Database Management
                        </a>
                    </li>

                </ul>

            </section>


            <!-- TUTORIALS -->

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


            <!-- ANNOUNCEMENTS -->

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


        <!-- SIDEBAR -->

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


    <!-- FOOTER -->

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
