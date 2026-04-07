<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php"); exit();
}

$msg = "";

if (isset($_POST['save'])) {
    $student_id     = $_POST['student_id'];
    $subject_id     = $_POST['subject_id'];
    $exam_name      = $_POST['exam_name'];
    $marks_obtained = $_POST['marks_obtained'];
    $total_marks    = $_POST['total_marks'];

    mysqli_query($conn,
        "INSERT INTO marks (student_id, subject_id, exam_name, marks_obtained, total_marks)
         VALUES ($student_id, $subject_id, '$exam_name', $marks_obtained, $total_marks)"
    );
    $msg = "Marks uploaded!";
}


if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM marks WHERE id=$del_id");
    $msg = "Marks deleted.";
}

$all_marks = mysqli_query($conn,
    "SELECT m.*, u.name as student_name, s.name as subject_name
     FROM marks m
     JOIN users u ON m.student_id = u.id
     JOIN subjects s ON m.subject_id = s.id
     ORDER BY m.id DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload Marks</title>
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
        <h3>Upload Marks</h3>
        <form method="POST">
            <label>Student</label>
            <select name="student_id" required>
                <option value="">-- Select Student --</option>
                <?php
                $students = mysqli_query($conn, "SELECT id, name FROM users WHERE role='student'");
                while ($s = mysqli_fetch_assoc($students)) {
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                } ?>
            </select>

            <label>Subject</label>
            <select name="subject_id" required>
                <option value="">-- Select Subject --</option>
                <?php
                $subjects = mysqli_query($conn, "SELECT * FROM subjects");
                while ($s = mysqli_fetch_assoc($subjects)) {
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                } ?>
            </select>

            <label>Exam Name</label>
            <input type="text" name="exam_name" placeholder="e.g. Unit Test 1, Mid Term" required>

            <label>Marks Obtained</label>
            <input type="number" name="marks_obtained" placeholder="e.g. 45" required>

            <label>Total Marks</label>
            <input type="number" name="total_marks" placeholder="e.g. 50" required>

            <button type="submit" name="save" class="btn btn-green">Upload Marks</button>
        </form>
    </div>

    <div class="card">
        <h3>All Marks Records</h3>
        <table>
            <tr>
                <th>Student</th><th>Subject</th><th>Exam</th>
                <th>Marks</th><th>Total</th><th>%</th><th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($all_marks)) {
                $pct = round(($row['marks_obtained'] / $row['total_marks']) * 100);
                $col = ($pct < 40) ? "red" : (($pct >= 75) ? "green" : "orange");
                echo "<tr>
                    <td>{$row['student_name']}</td>
                    <td>{$row['subject_name']}</td>
                    <td>{$row['exam_name']}</td>
                    <td>{$row['marks_obtained']}</td>
                    <td>{$row['total_marks']}</td>
                    <td style='color:$col; font-weight:bold'>$pct%</td>
                    <td>
                        <a href='?delete={$row['id']}' class='btn btn-red'
                           style='font-size:12px'
                           onclick='return confirm(\"Delete this record?\")'>Delete</a>
                    </td>
                </tr>";
            } ?>
        </table>
    </div>

</div>
</body>
</html>
