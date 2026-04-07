<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php"); exit();
}

$msg = "";


if (isset($_POST['add'])) {
    $subject_id = $_POST['subject_id'];
    $day        = $_POST['day'];
    $time_slot  = $_POST['time_slot'];
    mysqli_query($conn,
        "INSERT INTO timetable (subject_id, day, time_slot) VALUES ($subject_id, '$day', '$time_slot')"
    );
    $msg = "Timetable slot added!";
}

if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM timetable WHERE id=$del_id");
    $msg = "Slot deleted.";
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
    <title>Manage Timetable</title>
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
        <h3>Add Timetable Slot</h3>
        <form method="POST">
            <label>Subject</label>
            <select name="subject_id" required>
                <option value="">-- Select Subject --</option>
                <?php
                $subjects = mysqli_query($conn, "SELECT * FROM subjects");
                while ($s = mysqli_fetch_assoc($subjects)) {
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                } ?>
            </select>

            <label>Day</label>
            <select name="day" required>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
                <option value="Friday">Friday</option>
                <option value="Saturday">Saturday</option>
            </select>

            <label>Time Slot</label>
            <input type="text" name="time_slot" placeholder="e.g. 9:00 AM - 10:00 AM" required>

            <button type="submit" name="add" class="btn btn-green">Add Slot</button>
        </form>
    </div>

    
    <div class="card">
        <h3>Current Timetable</h3>
        <table>
            <tr><th>Day</th><th>Subject</th><th>Time</th><th>Action</th></tr>
            <?php while ($row = mysqli_fetch_assoc($timetable)) {
                echo "<tr>
                    <td>{$row['day']}</td>
                    <td>{$row['subject_name']}</td>
                    <td>{$row['time_slot']}</td>
                    <td>
                        <a href='?delete={$row['id']}' class='btn btn-red'
                           style='font-size:12px'
                           onclick='return confirm(\"Delete this slot?\")'>Delete</a>
                    </td>
                </tr>";
            } ?>
        </table>
    </div>

</div>
</body>
</html>
