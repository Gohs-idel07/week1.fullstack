<?php
require_once 'functions.php';


$featuredCourses = [
    [
        "title" => "HTML Basics",
        "description" => "Learn basic HTML tags.",
        "image" => "https://placehold.co/250x120?text=HTML",
        "alt" => "HTML image",
        "weeks" => 6,
        "category" => [
            "Level" => "Beginner",
            "Length" => formatDuration(6)
        ]
    ],
    [
        "title" => "PHP Basics",
        "description" => "Learn basic PHP variables and loops.",
        "image" => "https://placehold.co/250x120?text=PHP",
        "alt" => "PHP image",
        "weeks" => 1,
        "category" => [
            "Level" => "Beginner",
            "Length" => formatDuration(1)
        ]
    ],
    [
        "title" => "SQL Basics",
        "description" => "Learn basic database tables.",
        "image" => "https://placehold.co/250x120?text=SQL",
        "alt" => "SQL image",
        "weeks" => 4,
        "category" => [
            "Level" => "Intermediate",
            "Length" => formatDuration(4)
        ]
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
    <title>Week 2 Study Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>My Study Notes</h1>
        <nav>
            <ul>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#beginner">Beginner</a></li>
                <li><a href="#summary">Summary</a></li>
            </ul>
        </nav>
    </header>

    <div class="page-layout">
        <main>
            <section id="courses">
                <h2>All Courses</h2>
                <div class="card-container">
                    <?php foreach ($featuredCourses as $course) { ?>
                        <article>
                            <img src="<?php echo $course["image"]; ?>" alt="<?php echo $course["alt"]; ?>">
                            <h3><?php echo $course["title"]; ?></h3>
                            <p><?php echo $course["description"]; ?></p>
                            <p>Level: <?php echo $course["category"]["Level"]; ?></p>
                            <p>Length: <?php echo $course["category"]["Length"]; ?></p>
                        </article>
                    <?php } ?>
                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="card-container">
                    <?php foreach ($beginnerCourses as $course) { ?>
                        <article>
                            <img src="<?php echo $course["image"]; ?>" alt="<?php echo $course["alt"]; ?>">
                            <h3><?php echo $course["title"]; ?></h3>
                            <p><?php echo $course["description"]; ?></p>
                            <p>Length: <?php echo $course["category"]["Length"]; ?></p>
                        </article>
                    <?php } ?>
                </div>
            </section>

            <section id="summary">
                <h2>Course at a Glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $item) { ?>
                        <li><?php echo $item; ?></li>
                    <?php } ?>
                </ul>

                <p>Total study time: <?php echo formatDuration($totalWeeks); ?></p>
            </section>
        </main>

        <aside>
            <h2>Notice</h2>
            <p>Week 2 PHP workshop.</p>
        </aside>
    </div>

    <footer>
        <p>Student Learning Resource Platform</p>
        <p>Week 2 Workshop</p>
        <p class="footer-bottom">Simple PHP Project</p>
    </footer>

</body>
</html>