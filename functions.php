<?php
// ============================================================
// functions.php
// Reusable functions for the StudyNest courses (Week 2, Tasks 4 and 5).
// This file holds functions only: no HTML, no data and no page output.
// ============================================================

// Formats a number of weeks as text: 1 -> "1 week", 6 -> "6 weeks".
// Takes a number and returns text.
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level, for example "Beginner" (array_filter).
// Takes the list and a level name, and returns a shorter list.
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Builds the "Title (Length)" line for every course (array_map).
// Takes the list and returns a list of text lines.
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

// Adds up the length of every course (array_reduce).
// (int) turns "6 weeks" into 6. Takes the list and returns a number.
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
