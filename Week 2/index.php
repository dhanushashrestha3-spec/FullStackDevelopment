<?php


require_once 'functions.php';


$featuredCourses = [

    [
        "title" => "English",
        "description" => "Learn English grammar, vocabulary, reading and writing.",
        "image" => "https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600",
        "alt" => "Students learning in a classroom",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical skills through practice.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=600",
        "alt" => "Mathematics formulas and equations",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Science",
        "description" => "Discover the world through science and experiments.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600",
        "alt" => "Science laboratory equipment",
        "category" => [
            "Level" => "Advanced",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Nepali",
        "description" => "Learn Nepali language, grammar, literature and writing.",
        "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=600",
        "alt" => "Books for reading and study",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Computer",
        "description" => "Learn basic computer skills and digital technology.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504f3?w=600",
        "alt" => "Person learning on a computer",
        "category" => [
            "Level" => "Advanced",
            "Length" => "7 weeks"
        ]
    ],

    [
        "title" => "Social Studies",
        "description" => "Understand society, culture, history and geography.",
        "image" => "https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=600",
        "alt" => "Study planner and learning materials",
        "category" => [
            "Level" => "Beginner",
            "Length" => "3 weeks"
        ]
    ]

];





$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);


$totalWeeks = getTotalWeeks($featuredCourses);



require_once 'functions.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>धनुषा पाठशाला | Student Learning Platform</title>

    

</head>

<body>

    <!-- HEADER -->

    <header>

        <div class="logo">

            <h1>धनुषा पाठशाला</h1>

            <p>A Home of Learning and Knowledge</p>

        </div>

        <nav>

            <ul>

                <li><a href="#home">Home</a></li>

                <li><a href="#courses">Courses</a></li>

                <li><a href="#resources">Resources</a></li>

                <li><a href="#gallery">Gallery</a></li>

                <li><a href="#tutorials">Tutorials</a></li>

                <li><a href="#about">About</a></li>

                <li><a href="#contact">Contact</a></li>

            </ul>

        </nav>

    </header>


    <main>

        <!-- HOME SECTION -->

        <section id="home" class="hero">

            <div class="hero-content">

                <h2>Welcome to धनुषा पाठशाला!</h2>

                <p>
                    A little home of big dreams, endless learning,
                    and bright futures. Explore study materials,
                    exciting courses, helpful tutorials, and everything
                    you need to make learning fun and easy.
                </p>

                <a href="#courses" class="btn">
                    Explore Courses
                </a>

            </div>

            <figure class="hero-image">

                <img
                    src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=900"
                    alt="Children studying together">

                <figcaption>
                    Learning together every day
                </figcaption>

            </figure>

        </section>


    

        <section id="courses" class="section">

            <div class="section-heading">

                <h2>Our Learning Courses</h2>

                <p>
                    Explore different subjects and improve your knowledge.
                </p>

            </div>

            

            <div class="course-container">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= htmlspecialchars($course['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($course['alt'], ENT_QUOTES, 'UTF-8') ?>">

                        <h3>
                            <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course['description'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            <strong>Level:</strong>
                            <?= htmlspecialchars($course['category']['Level'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            <strong>Duration:</strong>
                            <?= htmlspecialchars($course['category']['Length'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>


            <!-- TASK 3.1: BEGINNER COURSES -->

            <div class="announcement">

                <h3>Beginner Courses</h3>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <h3>
                                <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course['description'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?= htmlspecialchars(formatDuration((int) $course['category']['Length']), ENT_QUOTES, 'UTF-8') ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>


            

            <div class="announcement">

                <h3>Course at a Glance</h3>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?= htmlspecialchars($summary, ENT_QUOTES, 'UTF-8') ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>


        

            <div class="announcement">

                <h3>Total Study Time</h3>

                <p>
                    Total study time:
                    <?= htmlspecialchars(formatDuration($totalWeeks), ENT_QUOTES, 'UTF-8') ?>
                </p>

            </div>

        </section>


        <!-- RESOURCES SECTION -->

        <section id="resources" class="section resources-section">

            <div class="section-heading">

                <h2>Learning Resources</h2>

                <p>
                    Helpful materials for your daily studies.
                </p>

            </div>

            <div class="resource-container">

                <article class="resource-card">

                    <h3>Study Notes</h3>

                    <p>
                        Read useful notes and important topics for your subjects.
                    </p>

                    <a href="#tutorials">Read Notes</a>

                </article>


                <article class="resource-card">

                    <h3>Practice Questions</h3>

                    <p>
                        Test your knowledge with practice questions and exercises.
                    </p>

                    <a href="#courses">Start Practice</a>

                </article>


                <article class="resource-card">

                    <h3>Online Books</h3>

                    <p>
                        Explore educational books and helpful reading materials.
                    </p>

                    <a href="#courses">Explore Books</a>

                </article>

            </div>


            <!-- ANNOUNCEMENTS -->

            <aside class="announcement">

                <h3>Announcements</h3>

                <p>
                    Welcome to धनुषा पाठशाला. Keep learning and exploring!
                </p>

                <p>
                    New learning materials will be added regularly.
                </p>

            </aside>

        </section>


        

        <section id="gallery" class="section">

            <div class="section-heading">

                <h2>Learning Gallery</h2>

                <p>
                    A collection of learning and classroom moments.
                </p>

            </div>

            <div class="gallery-container">

                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600"
                        alt="Classroom learning">

                    <figcaption>Classroom Learning</figcaption>

                </figure>


                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600"
                        alt="Reading time">

                    <figcaption>Reading Time</figcaption>

                </figure>


                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1516321318423-f06f85e504f3?w=600"
                        alt="Computer learning">

                    <figcaption>Computer Learning</figcaption>

                </figure>

            </div>

        </section>


        

        <section id="tutorials" class="section media-section">

            <div class="section-heading">

                <h2>Video and Audio Lessons</h2>

                <p>
                    Learn through educational videos and audio.
                </p>

            </div>


            

            <div class="media-box">

                <h3>Educational Video Lesson</h3>

                <video controls preload="metadata">

                    <source
                        src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                        type="video/mp4">

                    Your browser does not support video.

                </video>

                <p>
                    Watch videos and improve your knowledge.
                </p>

            </div>


    

            <div class="audio-box">

                <h3>Educational Audio Lesson</h3>

                <div class="audio-icon">sound</div>

                <audio controls preload="metadata">

                    <source
                        src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                        type="audio/mpeg">

                    Your browser does not support audio.

                </audio>

                <p>
                    Listen to audio and improve your learning experience.
                </p>

            </div>


            

            <div class="audio-box">

                <h3>Listen to a Learning Lesson</h3>

                <p id="lessonText">

                    Welcome to  धनुषा पाठशाला<.
                    Education is the key to success.
                    Read books, practice every day,
                    and continue learning new things.

                </p>

                <button onclick="playLesson()">
                    Play Lesson
                </button>

                <button onclick="pauseLesson()">
                    Pause
                </button>

                <button onclick="stopLesson()">
                    Stop
                </button>

            </div>

        </section>


        

        <section id="about" class="section about-section">

            <div class="section-heading">

                <h2>About धनुषा पाठशाला</h2>

            </div>

            <p>

                धनुषा पाठशाला is a student learning resource platform
                created to make education simple, interesting and accessible.

                Students can explore different subjects, read learning
                materials, watch educational videos and listen to audio lessons.

            </p>

        </section>


        

        <section id="contact" class="section contact-section">

            <div class="section-heading">

                <h2>Contact Us</h2>

                <p>
                    We respect your questions and suggestions.
                </p>

            </div>

            <div class="contact-box">

                <p>
                    <strong>Website:</strong> धनुषा पाठशाला
                </p>

                <p>
                    <strong>Email:</strong> student@example.com
                </p>

                <p>
                    <strong>Location:</strong> Damak, Nepal
                </p>

            </div>

        </section>

    </main>


    

    <footer>

        <h3>धनुषा पाठशाला</h3>

        <p>Learn Today, Lead Tomorrow.</p>

        <p>
            &copy; 2026 धनुषा पाठशाला. All rights reserved.
        </p>

    </footer>


    

    <script>

        function playLesson() {

            if (!("speechSynthesis" in window)) {

                alert("Sorry! Your browser does not support text-to-speech.");

                return;

            }

            window.speechSynthesis.cancel();

            let text = document.getElementById("lessonText").innerText;

            let speech = new SpeechSynthesisUtterance(text);

            speech.lang = "en-US";

            speech.rate = 0.9;

            speech.pitch = 1;

            window.speechSynthesis.speak(speech);

        }


        function pauseLesson() {

            if (window.speechSynthesis.speaking) {

                window.speechSynthesis.pause();

            }

        }


        function stopLesson() {

            window.speechSynthesis.cancel();

        }

    </script>

</body>

</html>