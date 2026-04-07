<?php

session_start();
include "../db.php";


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit();
}

$id = $_SESSION['user_id'];


$profile = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT u.name, u.email, u.roll_number, s.class, s.fee_status
     FROM users u JOIN students s ON u.id = s.user_id
     WHERE u.id = $id"
));


$total_subjects = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM subjects"));


$total_ann = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM announcements"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>


<div class="navbar">
    <strong>Student Portal</strong>
    <div>
        <a href="dashboard.php">Home</a>
        <a href="attendance.php">Attendance</a>
        <a href="marks.php">Marks</a>
        <a href="timetable.php">Timetable</a>
        <a href="announcements.php">Notices</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

  
    <h2 style="margin-bottom:20px">Welcome, <?= $profile['name'] ?>!</h2>

   
    <div class="stats">
        <div class="stat-box">
            <h2><?= $total_subjects ?></h2>
            <p>Enrolled Subjects</p>
        </div>
        <div class="stat-box">
            <h2><?= $total_ann ?></h2>
            <p>Announcements</p>
        </div>
        <div class="stat-box">
            <h2 style="color:<?= $profile['fee_status']=='paid'?'green':'red' ?>">
                <?= strtoupper($profile['fee_status']) ?>
            </h2>
            <p>Fee Status</p>
        </div>
    </div>


    <div class="card">
        <h3>My Profile</h3>
        <table>
            <tr><th>Name</th><td><?= $profile['name'] ?></td></tr>
            <tr><th>Email</th><td><?= $profile['email'] ?></td></tr>
            <tr><th>Roll Number</th><td><?= $profile['roll_number'] ?></td></tr>
            <tr><th>Class</th><td><?= $profile['class'] ?></td></tr>
            <tr><th>Fee Status</th><td><?= $profile['fee_status'] ?></td></tr>
        </table>
    </div>

</div>
</body>
</html>
