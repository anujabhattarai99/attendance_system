<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}

$sql = "SELECT a.id, s.name, s.email, a.date, a.status 
        FROM attendance a 
        JOIN students s ON a.student_id = s.id 
        ORDER BY a.date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
</head>
<body>
    <h2>Attendance Records</h2>

    <?php
    if ($result && $result->num_rows > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Date</th><th>Status</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['date'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "No attendance records found.";
    }
    ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
