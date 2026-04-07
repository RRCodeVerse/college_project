<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php"); exit();
}

$msg = "";


if (isset($_POST['save'])) {
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $date       = $_POST['date'];
    $status     = $_POST['status'];

    
    $check = mysqli_query($conn,
        "SELECT * FROM attendance WHERE student_id=$student_id AND subject_id=$subject_id AND date='$date'"
    );

    if (mysqli_num_rows($check) > 0) {
       
        mysqli_query($conn,
            "UPDATE attendance SET status='$status'
             WHERE student_id=$student_id AND subject_id=$subject_id AND date='$date'"
        );
        $msg = "Attendance updated!";
    } else {
        
        mysqli_query($conn,
            "INSERT INTO attendance (student_id, subject_id, date, status)
             VALUES ($student_id, $subject_id, '$date', '$status')"
        );
        $msg = "Attendance saved!";
    }
}


$students = mysqli_query($conn, "SELECT id, name, roll_number FROM users WHERE role='student'");

$subjects = mysqli_query($conn, "SELECT * FROM subjects");

$recent = mysqli_query($conn,
    "SELECT a.*, u.name as student_name, s.name as subject_name
     FROM attendance a
     JOIN users u ON a.student_id = u.id
     JOIN subjects s ON a.subject_id = s.id
     ORDER BY a.date DESC LIMIT 20"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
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

    <?php if ($msg) echo "<p class='msg-success'>$msg</p>"; ?>

    <div class="card">
        <h3>Mark Attendance</h3>
        <form method="POST">
            <label>Student</label>
            <select name="student_id" required>
                <option value="">-- Select Student --</option>
                <?php
               
                $students2 = mysqli_query($conn, "SELECT id, name, roll_number FROM users WHERE role='student'");
                while ($s = mysqli_fetch_assoc($students2)) {
                    echo "<option value='{$s['id']}'>{$s['name']} ({$s['roll_number']})</option>";
                } ?>
            </select>

            <label>Subject</label>
            <select name="subject_id" required>
                <option value="">-- Select Subject --</option>
                <?php
                $subjects2 = mysqli_query($conn, "SELECT * FROM subjects");
                while ($s = mysqli_fetch_assoc($subjects2)) {
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                } ?>
            </select>

            <label>Date</label>
            <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>

            <label>Status</label>
            <select name="status" required>
                <option value="present">Present</option>
                <option value="absent">Absent</option>
            </select>

            <button type="submit" name="save" class="btn btn-green">Save Attendance</button>
        </form>
    </div>

    
    <div class="card">
        <h3>Recent Attendance (Last 20)</h3>
        <table>
            <tr><th>Student</th><th>Subject</th><th>Date</th><th>Status</th></tr>
            <?php while ($row = mysqli_fetch_assoc($recent)) {
                $cls = ($row['status'] == 'present') ? 'badge-present' : 'badge-absent';
                echo "<tr>
                    <td>{$row['student_name']}</td>
                    <td>{$row['subject_name']}</td>
                    <td>{$row['date']}</td>
                    <td class='$cls'>" . strtoupper($row['status']) . "</td>
                </tr>";
            } ?>
        </table>
    </div>

</div>
</body>
</html>
