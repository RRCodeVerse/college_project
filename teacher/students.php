<?php

session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php"); exit();
}

$msg = "";


if (isset($_POST['add'])) {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $pass   = $_POST['password'];
    $roll   = $_POST['roll'];
    $class  = $_POST['class'];

    
    mysqli_query($conn,
        "INSERT INTO users (name, email, password, role, roll_number)
         VALUES ('$name', '$email', '$pass', 'student', '$roll')"
    );

    
    $new_id = mysqli_insert_id($conn);

  
    mysqli_query($conn,
        "INSERT INTO students (user_id, roll_number, class)
         VALUES ($new_id, '$roll', '$class')"
    );

    $msg = "Student added successfully!";
}


if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE user_id = $del_id");
    mysqli_query($conn, "DELETE FROM users WHERE id = $del_id");
    $msg = "Student deleted.";
}


if (isset($_POST['update'])) {
    $uid   = $_POST['uid'];
    $name  = $_POST['name'];
    $class = $_POST['class'];
    mysqli_query($conn, "UPDATE users SET name='$name' WHERE id=$uid");
    mysqli_query($conn, "UPDATE students SET class='$class' WHERE user_id=$uid");
    $msg = "Student updated.";
}


$students = mysqli_query($conn,
    "SELECT u.id, u.name, u.email, u.roll_number, s.class, s.fee_status
     FROM users u JOIN students s ON u.id = s.user_id"
);


$edit_student = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_student = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT u.id, u.name, s.class FROM users u JOIN students s ON u.id = s.user_id WHERE u.id=$edit_id"
    ));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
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
        <h3><?= $edit_student ? "Edit Student" : "Add New Student" ?></h3>

        <?php if ($edit_student): ?>
        
        <form method="POST">
            <input type="hidden" name="uid" value="<?= $edit_student['id'] ?>">
            <label>Name</label>
            <input type="text" name="name" value="<?= $edit_student['name'] ?>" required>
            <label>Class</label>
            <input type="text" name="class" value="<?= $edit_student['class'] ?>" required>
            <button type="submit" name="update" class="btn btn-orange">Update Student</button>
            <a href="students.php" class="btn btn-blue">Cancel</a>
        </form>

        <?php else: ?>
       
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Student name" required>
            <label>Email</label>
            <input type="email" name="email" placeholder="Email" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Set password" required>
            <label>Roll Number</label>
            <input type="text" name="roll" placeholder="e.g. CS102" required>
            <label>Class</label>
            <input type="text" name="class" placeholder="e.g. 10-A" required>
            <button type="submit" name="add" class="btn btn-green">Add Student</button>
        </form>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>All Students</h3>
        <table>
            <tr>
                <th>Name</th><th>Email</th><th>Roll No</th><th>Class</th><th>Fee</th><th>Actions</th>
            </tr>
            <?php while ($s = mysqli_fetch_assoc($students)) { ?>
            <tr>
                <td><?= $s['name'] ?></td>
                <td><?= $s['email'] ?></td>
                <td><?= $s['roll_number'] ?></td>
                <td><?= $s['class'] ?></td>
                <td><?= $s['fee_status'] ?></td>
                <td>
                    <a href="?edit=<?= $s['id'] ?>" class="btn btn-orange" style="font-size:12px">Edit</a>
                    <a href="?delete=<?= $s['id'] ?>" class="btn btn-red" style="font-size:12px"
                       onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>
</body>
</html>
