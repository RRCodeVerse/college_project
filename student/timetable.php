<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php"); exit();
}


$timetable = mysqli_query($conn,
    "SELECT t.*, s.name as subject_name
     FROM timetable t JOIN subjects s ON t.subject_id = s.id
     ORDER BY t.day"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Timetable</title>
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
        <h3>Class Timetable</h3>



        <table>
            <tr>
                <th>Day</th>
                <th>Subject</th>
                <th>Time</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($timetable)) {
                echo "<tr>
                    <td>{$row['day']}</td>
                    <td>{$row['subject_name']}</td>
                    <td>{$row['time_slot']}</td>
                </tr>";
            } ?>
        </table>
    </div>
</div>
</body>
</html>
