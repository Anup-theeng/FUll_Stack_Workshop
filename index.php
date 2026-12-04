<?php
require_once 'functions.php';
require_once 'functions.php'; // Safe to call again because require_once loads only once

$featuredCourses = [
    [
        "title" => "HTML & CSS Basics",
        "description" => "Learn how webpages are structured with HTML and styled with CSS. Start by building your own simple website.",
        "image" => "images/htmlcode.jpg",
        "alt" => "Code displayed on a computer screen",
        "category" => [
            "Topic" => "Web development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "url" => "https://www.w3schools.com/html/",
        "cta" => "Start learning",
        "featured" => true
    ],
    [
        "title" => "Java Basics",
        "description" => "Understand variables, conditions, loops and methods.",
        "image" => "images/java.jpg",
        "alt" => "Java code on laptop",
        "category" => [
            "Topic" => "Programming",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "url" => "https://www.w3schools.com/java/",
        "cta" => "Start learning",
        "featured" => false
    ],
    [
        "title" => "Python",
        "description" => "Explore Python basics and learn how to work with data.",
        "image" => "images/python.jpg",
        "alt" => "Charts and data displayed on a screen",
        "category" => [
            "Topic" => "Data",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "url" => "https://www.w3schools.com/python/",
        "cta" => "Start learning",
        "featured" => false
    ],
    [
        "title" => "MySQL",
        "description" => "Understand how databases work.",
        "image" => "images/mysql.jpg",
        "alt" => "Laptop used for database",
        "category" => [
            "Topic" => "Database",
            "Level" => "Intermediate",
            "Length" => "3 weeks"
        ],
        "url" => "https://www.w3schools.com/mysql/",
        "cta" => "Explore resources",
        "featured" => false
    ],
    [
        "title" => "C++",
        "description" => "Learn how to create computer programs.",
        "image" => "images/c++.jpg",
        "alt" => "Laptop used for C++",
        "category" => [
            "Topic" => "Programming",
            "Level" => "Intermediate",
            "Length" => "1 week"
        ],
        "url" => "https://www.w3schools.com/cpp/",
        "cta" => "Explore resources",
        "featured" => false
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Zone | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="#courses" class="skip-link">Skip to content</a>

    <header class="site-header">
        <nav>
            <a href="#" class="logo">Learning<span>Zone</span></a>

            <ul class="nav-links">
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#tutorial">Tutorials</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-inner">
            <div class="hero-text">
                <h1>Make learning a daily habit.</h1>
                <p>
                    Get helpful courses, study materials and tutorials in one single place. Learn at your own pace and build your knowledge endlessly.
                </p>
                <div class="hero-actions">
                    <a href="#courses" class="button">Explore courses</a>
                    <a href="#tutorial" class="text-link">Watch a tutorial</a>
                </div>
            </div>
            <img src="images/laptop.jpg" alt="Student studying with a laptop">
        </div>
    </section>

    <main>
        <div class="content">
            <section class="gallery-section" id="courses">
                <div class="section-head">
                    <h2>Explore courses</h2>
                    <p>Pick a subject and start with the basics.</p>
                </div>
                <div class="gallery">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card<?= !empty($course["featured"]) ? " feature" : "" ?>">
                            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" loading="lazy">
                            <div class="card-body">
                                <p class="tag"><?= htmlspecialchars($course["category"]["Topic"]) ?></p>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <p class="course-meta"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?></p>
                                <a href="<?= htmlspecialchars($course["url"]) ?>" class="card-link"><?= htmlspecialchars($course["cta"]) ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="gallery-section" id="beginner-courses">
                <div class="section-head">
                    <h2>Beginner courses</h2>
                    <p>Start here if you are new to these topics.</p>
                </div>
                <div class="gallery">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" loading="lazy">
                            <div class="card-body">
                                <p class="tag"><?= htmlspecialchars($course["category"]["Topic"]) ?></p>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <p class="course-meta"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?></p>
                                <a href="<?= htmlspecialchars($course["url"]) ?>" class="card-link"><?= htmlspecialchars($course["cta"]) ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="resources-section" id="at-a-glance">
                <div class="section-head">
                    <h2>Courses at a glance</h2>
                    <p>Course titles and estimated study lengths.</p>
                </div>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
            </section>

            <section class="resources-section" id="resources">
                <div class="section-head">
                    <h2>Useful sites</h2>
                    <p>Free sites to keep learning beyond these courses.</p>
                </div>
                <div class="resource-list">
                    <article>
                        <h3>W3Schools</h3>
                        <p>Beginner-friendly tutorials for HTML, CSS, Java and Python.</p>
                        <a href="https://www.w3schools.com/" class="card-link">Visit website</a>
                    </article>

                    <article>
                        <h3>MDN Web Docs</h3>
                        <p>Guides and references for learning web development.</p>
                        <a href="https://developer.mozilla.org/" class="card-link">Visit website</a>
                    </article>

                    <article>
                        <h3>Khan Academy</h3>
                        <p>Free lessons and practice in different academic subjects.</p>
                        <a href="https://www.khanacademy.org/" class="card-link">Visit website</a>
                    </article>
                </div>
            </section>

            <section class="media-section" id="tutorial">
                <div class="section-head">
                    <h2>Learn with tutorials</h2>
                    <p>Watch, listen and follow along.</p>
                </div>

                <figure class="media-figure">
                    <img src="images/students.jpg" alt="Students learning together at a table" loading="lazy">
                    <figcaption>Learning can happen through reading, watching and listening.</figcaption>
                </figure>

                <div class="media-grid">
                    <article>
                        <h3>Web Development Tutorial</h3>
                        <video controls preload="metadata">
                            <source src="videos/WebTutorial.mp4" type="video/mp4">
                            Your browser does not support the video element.
                        </video>
                    </article>
                    <article>
                        <h3>Java Tutorial</h3>
                        <video controls preload="metadata">
                            <source src="videos/JavaTutorial.mp4" type="video/mp4">
                            Your browser does not support the video element.
                        </video>
                    </article>
                    <article>
                        <h3>Python Tutorial</h3>
                        <video controls preload="metadata">
                            <source src="videos/PythonTutorial.mp4" type="video/mp4">
                            Your browser does not support the video element.
                        </video>
                    </article>
                    <article class="audio">
                        <h3>Audio lesson</h3>
                        <audio controls preload="none">
                            <source src="audio/keyboard.mp3" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    </article>
                </div>
            </section>
        </div>

        <!-- SIDEBAR -->
        <aside id="about">
            <h2>About Learning Zone</h2>

            <figure>
                <img src="images/learning.jpg" alt="Students working together" loading="lazy">
                <figcaption>A place to learn and share knowledge.</figcaption>
            </figure>

            <p>
                Learning Zone brings useful learning materials together
                so students can explore topics and practise new skills.
            </p>

            <h3>Study tips</h3>
            <dl class="meta-list">
                <dt>Small changes make a big difference</dt>
                <dd>Set a small goal for each study session.</dd>

                <dt>Don't stop at the theory</dt>
                <dd>Try examples after learning a new topic.</dd>

                <dt>Revise quickly</dt>
                <dd>Go over your notes regularly.</dd>
            </dl>

            <h3>Quick Navigations</h3>
            <ul class="quick-links">
                <li><a href="#courses">Browse courses</a></li>
                <li><a href="#resources">Find resources</a></li>
                <li><a href="#tutorial">Watch and listen</a></li>
            </ul>
        </aside>
    </main>

    <!-- FOOTER -->
    <footer id="contact">
        <p>Learning Zone / Student Learning Resource Platform</p>
        <p class="footer-mail"><a href="mailto:LearningZone@194.com">LearningZone@194.com</a></p>
    </footer>
</body>
</html>