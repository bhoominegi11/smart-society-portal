<?php include 'db.php'; 
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher'){
    header("Location: login.php");
}
?>

<h2>Welcome Admin</h2>

<a href="generate_qr.php">Generate QR</a><br>
<a href="view_attendance.php">View Attendance</a><br>
<a href="logout.php">Logout</a>
