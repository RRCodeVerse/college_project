<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php"); exit();
}

$id = $_SESSION['user_id'];

$subjects = mysqli_query($conn, "SELECT * FROM subjects");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>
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
        <h3>My Attendance (Subject-wise)</h3>
        <table>
            <tr>
                <th>Subject</th>
                <th>Total Classes</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Percentage</th>
            </tr>

            <?php
            
            while ($sub = mysqli_fetch_assoc($subjects)) {
                $sub_id = $sub['id'];

               
                $total = mysqli_num_rows(mysqli_query($conn,
                    "SELECT * FROM attendance WHERE student_id=$id AND subject_id=$sub_id"
                ));

                
                $present = mysqli_num_rows(mysqli_query($conn,
                    "SELECT * FROM attendance WHERE student_id=$id AND subject_id=$sub_id AND status='present'"
                ));

                $absent = $total - $present;
                $percent = ($total > 0) ? round(($present / $total) * 100) : 0;

                $color = ($percent < 75) ? "red" : "green";

                echo "<tr>
                    <td>{$sub['name']}</td>
                    <td>$total</td>
                    <td class='badge-present'>$present</td>
                    <td class='badge-absent'>$absent</td>
                    <td style='color:$color; font-weight:bold'>$percent%</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>
