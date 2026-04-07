<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php"); exit();
}


$total_students = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));

$total_subjects = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM subjects"));

$total_ann = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM announcements"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="navbar">
    <strong>Teacher Portal</strong>
    <div>
        <a href="dashboard.php">Home</a>
        <a href="students.php">Students</a>
        <a href="attendance.php">Attendance</a>
        <a href="marks.php">Marks</a>
        <a href="announcements.php">Announce</a>
        <a href="timetable.php">Timetable</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2 style="margin-bottom:20px">Welcome, <?= $_SESSION['name'] ?>!</h2>

    
    <div class="stats">
        <div class="stat-box">
            <h2><?= $total_students ?></h2>
            <p>Total Students</p>
        </div>
        <div class="stat-box">
            <h2><?= $total_subjects ?></h2>
            <p>Subjects</p>
        </div>
        <div class="stat-box">
            <h2><?= $total_ann ?></h2>
            <p>Announcements</p>
        </div>
    </div>

    
    <div class="card">
        <h3>Quick Actions</h3>
        <a href="students.php" class="btn btn-blue">Manage Students</a>&nbsp;
        <a href="attendance.php" class="btn btn-green">Mark Attendance</a>&nbsp;
        <a href="marks.php" class="btn btn-orange">Upload Marks</a>&nbsp;
        <a href="announcements.php" class="btn btn-red">Post Notice</a>
    </div>

</div>
</body>
</html>
