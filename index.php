<?php
require_once 'functions.php';
require_once 'functions.php'; // Tested twice: require_once prevents duplicate function errors

$featuredCourses = [
    [
        "title" => "HTML Reference",
        "description" => "Every HTML element and semantic structure explained with practical examples.",
        "image" => "html.png",
        "alt" => "HTML5 logo",
        "category" => [
            "Type" => "Documentation",
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "CSS Layout Guide",
        "description" => "Master responsive layouts with Flexbox and Grid step by step.",
        "image" => "css.png",
        "alt" => "CSS3 logo",
        "category" => [
            "Type" => "Guide",
            "Level" => "Beginner",
            "Length" => 8
        ]
    ],
    [
        "title" => "PHP Basics",
        "description" => "Build dynamic web pages using PHP arrays, loops, functions, and forms.",
        "image" => "php.png",
        "alt" => "PHP logo",
        "category" => [
            "Type" => "Practice",
            "Level" => "Intermediate",
            "Length" => 10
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
    <title>Student Learning Resource Platform</title>

    <style>
        :root {
            --bg: #f3f6fb;
            --surface: #ffffff;
            --text: #182230;
            --muted: #55657d;
            --primary: #0b5ed7;
            --primary-soft: #e7f0ff;
            --accent-soft: #eafaf1;
            --accent-text: #157347;
            --border: #e2e8f0;
            --shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 32px 20px 56px;
            line-height: 1.55;
        }

        .page-wrapper {
            max-width: 980px;
            margin: 0 auto;
        }

        .page-header {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px 32px;
            box-shadow: var(--shadow);
            margin-bottom: 32px;
        }

        .page-header h1 {
            margin: 0 0 8px;
            font-size: 28px;
            letter-spacing: -0.02em;
        }

        .page-header p {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
        }

        .section-block {
            margin-bottom: 36px;
        }

        .section-heading {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            margin: 0 0 16px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 21px;
            letter-spacing: -0.01em;
        }

        .section-count {
            font-size: 13px;
            color: var(--muted);
            font-weight: 600;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 20px;
        }

        .course-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .course-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
        }

        .card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .course-img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 8px;
            flex-shrink: 0;
        }

        .card-meta {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 6px;
        }

        .badge {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .badge-type {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .badge-level {
            background: var(--accent-soft);
            color: var(--accent-text);
        }

        .duration-pill {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f1f5f9;
            color: var(--text);
        }

        .course-card h3 {
            margin: 0 0 8px;
            font-size: 18px;
            color: var(--text);
        }

        .course-card p {
            margin: 0;
            font-size: 14px;
            color: var(--muted);
        }

        .summary-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px 28px;
            box-shadow: var(--shadow);
        }

        .summary-card h2 {
            margin: 0 0 14px;
            font-size: 21px;
        }

        .summary-list {
            margin: 0 0 20px;
            padding-left: 20px;
        }

        .summary-list li {
            padding: 5px 0;
            font-size: 15px;
        }

        .total-study-time {
            margin: 0;
            padding-top: 14px;
            border-top: 1px solid var(--border);
            font-size: 16px;
            font-weight: 700;
            color: var(--primary);
        }

        @media (max-width: 600px) {
            body {
                padding: 18px 14px 40px;
            }

            .page-header {
                padding: 20px;
            }

            .page-header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <header class="page-header">
            <h1>Student Learning Resource Platform</h1>
            <p>Explore structured courses, beginner-friendly tracks, and total study time at a glance.</p>
        </header>

        <main>
            <section class="section-block">
                <div class="section-heading">
                    <h2>All Courses &amp; Resources</h2>
                    <span class="section-count"><?= count($featuredCourses) ?> items</span>
                </div>
                <div class="cards-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <?= renderCourseCard($course) ?>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="section-block">
                <div class="section-heading">
                    <h2>Beginner Courses</h2>
                    <span class="section-count"><?= count($beginnerCourses) ?> courses</span>
                </div>
                <div class="cards-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <?= renderCourseCard($course) ?>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="summary-card">
                <h2>Courses at a Glance</h2>
                <ul class="summary-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-study-time">
                    Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
                </p>
            </section>
        </main>
    </div>
</body>

</html>