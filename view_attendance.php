<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
</head>
<body>
    <h2>Attendance Records</h2>
    <table border="1">
        <tr><th>Name</th><th>Date</th></tr>
        <?php
        $sql = "SELECT students.name, attendance.date FROM attendance
                JOIN students ON attendance.student_id = students.id
                ORDER BY attendance.date DESC";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>{$row['name']}</td><td>{$row['date']}</td></tr>";
        }
        ?>
    </table>
</body>
</html>
