<?php
session_start();
include "db.php";

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}

// Run query to fetch students
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
</head>
<body>
    <h2>Student List</h2>

    <?php
    if ($result && $result->num_rows > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Photo</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['photo'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "No students found.";
    }
    ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
