<?php

// Format duration as "1 week" or "X weeks"
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keep only items matching a specific level (e.g., "Beginner")
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => ($course["category"]["Level"] ?? "") === $level
    );
}

// Build "Title (X weeks)" summary items
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"] ?? 0) . ")",
        $courses
    );
}

// Sum total study weeks across all items
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) ($course["category"]["Length"] ?? 0),
        0
    );
}

// Render a single course card cleanly so HTML isn't duplicated
function renderCourseCard($course) {
    $title = htmlspecialchars($course["title"]);
    $description = htmlspecialchars($course["description"]);
    $image = htmlspecialchars($course["image"]);
    $alt = htmlspecialchars($course["alt"]);
    $type = htmlspecialchars($course["category"]["Type"]);
    $level = htmlspecialchars($course["category"]["Level"]);
    $duration = htmlspecialchars(formatDuration($course["category"]["Length"]));

    return <<<HTML
    <article class="course-card">
        <div class="card-top">
            <img src="{$image}" alt="{$alt}" class="course-img">
            <div class="card-meta">
                <span class="badge badge-type">{$type}</span>
                <span class="badge badge-level">{$level}</span>
                <span class="duration-pill">{$duration}</span>
            </div>
        </div>
        <h3>{$title}</h3>
        <p>{$description}</p>
    </article>
    HTML;
}