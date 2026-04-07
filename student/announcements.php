<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php"); exit();
}

$ann = mysqli_query($conn,
    "SELECT a.message, a.created_at, u.name as teacher_name
     FROM announcements a JOIN users u ON a.teacher_id = u.id
     ORDER BY a.created_at DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Announcements</title>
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
    <div class="card">
        <h3>Announcements & Notices</h3>

        <?php if (mysqli_num_rows($ann) == 0) {
            echo "<p>No announcements yet.</p>";
        } ?>

        <?php while ($row = mysqli_fetch_assoc($ann)) { ?>
        <div style="border-left: 4px solid #3498db; 
                    padding: 10px 15px; margin-bottom: 15px; background: #f9f9f9;
                    border-radius: 4px;">
                    
            <p style="margin-bottom:5px"><?= $row['message'] ?></p>
            <small style="color:#888">
                Posted by <?= $row['teacher_name'] ?> on <?= date("d M Y", strtotime($row['created_at'])) ?>
            </small>
        </div>
        <?php } ?>

    </div>
</div>
</body>
</html>
