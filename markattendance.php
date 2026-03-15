<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['attendance'] as $student_id => $status) {
        $date = date('Y-m-d');
        $sql = "INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $student_id, $date, $status);
        $stmt->execute();
    }
    echo "Attendance marked successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
</head>
<body>
    <h2>Mark Attendance</h2>
    <form method="post" action="markattendance.php">
        <table border="1" cellpadding="10">
            <tr><th>Name</th><th>Email</th><th>Status</th></tr>
            <?php
            $result = $conn->query("SELECT * FROM students");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>
                        <select name='attendance[" . $row['id'] . "]'>
                            <option value='Present'>Present</option>
                            <option value='Absent'>Absent</option>
                        </select>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" value="Submit Attendance">
    </form>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
