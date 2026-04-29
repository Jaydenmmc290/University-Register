<?php require_once(__DIR__ . "/../config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrar System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<header>
    <h1>University Registrar System</h1>
</header>
<nav class="top-nav">
    <a href="<?= BASE_URL ?>index.php">Home</a> |
    <a href="<?= BASE_URL ?>Student/list.php">Students</a> |
    <a href="<?= BASE_URL ?>Course/list.php">Courses</a> |
    <a href="<?= BASE_URL ?>Course_Offering/list.php">Course Offerings</a> |
    <a href="<?= BASE_URL ?>Classroom/list.php">Classrooms</a> |
    <a href="<?= BASE_URL ?>Department/list.php">Departments</a> |
    <a href="<?= BASE_URL ?>Instructor/list.php">Instructors</a> |
    <a href="<?= BASE_URL ?>Enrollment/list.php">Enrollments</a> |
    <a href="<?= BASE_URL ?>Grade/list.php">Grades</a> |
    <a href="<?= BASE_URL ?>reports/report1_schedule.php">Reports</a>
</nav>