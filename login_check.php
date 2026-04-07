<?php
session_start();
include "db.php";

$email    = $_POST['email'];
$password = $_POST['password'];  

$sql    = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['role']    = $user['role'];

   
    if ($user['role'] == 'teacher') {
        header("Location: teacher/dashboard.php");
    } else {
        header("Location: student/dashboard.php");
    }

} else {
    
    header("Location: index.php?error=1");
}
exit();
?>
