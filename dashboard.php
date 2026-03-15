<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>VIRTUAL ATTENDANCE</header>
    <div class="container">
        <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
        <a href="student.php">Add Student</a>
        <a href="viewstudent.php">View Students</a>
        <a href="markattendance.php">Mark Attendance</a>
        <a href="viewattendance.php">View Attendance</a>
        <a href="Logout.php">Logout</a>
    </div>
</body>
</html>
