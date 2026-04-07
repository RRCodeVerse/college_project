<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php"); exit();
}

$id = $_SESSION['user_id'];

$marks = mysqli_query($conn,
    "SELECT m.*, s.name as subject_name
     FROM marks m JOIN subjects s ON m.subject_id = s.id
     WHERE m.student_id = $id"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Marks</title>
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
        <h3>My Results / Marks</h3>
        <table>
            <tr>
                <th>Subject</th>
                <th>Exam</th>
                <th>Marks</th>
                <th>Total</th>
                <th>Percentage</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($marks)) {
                $percent = round(($row['marks_obtained'] / $row['total_marks']) * 100);
                $color = ($percent < 40) ? "red" : (($percent >= 75) ? "green" : "orange");

                echo "<tr>
                    <td>{$row['subject_name']}</td>
                    <td>{$row['exam_name']}</td>
                    <td>{$row['marks_obtained']}</td>
                    <td>{$row['total_marks']}</td>
                    <td style='color:$color; font-weight:bold'>$percent%</td>
                </tr>";
            } ?>
        </table>
    </div>
</div>
</body>
</html>
