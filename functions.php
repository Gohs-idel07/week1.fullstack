<?php

// Turns 1 into "1 week" and any other number like 6 into "6 weeks"
function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }
}

// Keeps only courses that match the level you ask for (like "Beginner")
function getCoursesByLevel($courses, $level) {
    $result = [];
    foreach ($courses as $course) {
        if ($course["category"]["Level"] == $level) {
            $result[] = $course;
        }
    }
    return $result;
}

// Makes a simple text list like "HTML Basics (6 weeks)"
function getCourseSummaries($courses) {
    $summaries = [];
    foreach ($courses as $course) {
        $line = $course["title"] . " (" . $course["category"]["Length"] . ")";
        $summaries[] = $line;
    }
    return $summaries;
}

// Adds up the weeks of all courses into one number
function getTotalWeeks($courses) {
    $total = 0;
    foreach ($courses as $course) {
        $total = $total + $course["weeks"];
    }
    return $total;
}