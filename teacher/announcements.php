<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php"); exit();
}

$msg = "";
$teacher_id = $_SESSION['user_id'];


if (isset($_POST['post'])) {
    $message = $_POST['message'];
    mysqli_query($conn,
        "INSERT INTO announcements (teacher_id, message) VALUES ($teacher_id, '$message')"
    );
    $msg = "Announcement posted!";
}


if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM announcements WHERE id=$del_id");
    $msg = "Announcement deleted.";
}

$ann = mysqli_query($conn,
    "SELECT a.*, u.name as teacher_name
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
        <h3>Post New Announcement</h3>
        <form method="POST">
            <label>Message</label>
            <textarea name="message" rows="4" placeholder="Write your announcement here..." required></textarea>
            <button type="submit" name="post" class="btn btn-blue">Post Announcement</button>
        </form>
    </div>

   
    <div class="card">
        <h3>All Announcements</h3>

        <?php if (mysqli_num_rows($ann) == 0) {
            echo "<p>No announcements yet.</p>";
        } ?>

        <?php while ($row = mysqli_fetch_assoc($ann)) { ?>
        <div style="border-left: 4px solid #3498db;
          padding: 10px 15px; margin-bottom: 15px; 
          background: #f9f9f9; 
          border-radius: 4px;">
            <p style="margin-bottom:5px"><?= $row['message'] ?></p>
            <small style="color:#888">
                By <?= $row['teacher_name'] ?> on <?= date("d M Y", strtotime($row['created_at'])) ?>
            </small>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-red"
               style="font-size:11px; padding:4px 10px; float:right"
               onclick="return confirm('Delete this announcement?')">Delete</a>
        </div>
        <?php } ?>
    </div>

</div>
</body>
</html>
