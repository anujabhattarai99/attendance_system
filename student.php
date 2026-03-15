<?php
session_start();
include "db.php";

// Session check
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission
if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    // Insert into students table
    $sql = "INSERT INTO students (name, email) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $email);

    if ($stmt->execute()) {
        echo "Student added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h2>Add Student</h2>
    <form method="post" action="add_student.php">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <input type="submit" name="submit" value="Add Student">
    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
