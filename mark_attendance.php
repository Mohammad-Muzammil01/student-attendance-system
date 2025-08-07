<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
</head>
<body>
    <h2>Mark Attendance</h2>
    <form method="post">
        Date: <input type="date" name="date" required><br><br>
        <?php
        $result = $conn->query("SELECT * FROM students");
        while ($row = $result->fetch_assoc()) {
            echo "<input type='checkbox' name='present[]' value='{$row['id']}'> {$row['name']}<br>";
        }
        ?>
        <br>
        <button type="submit">Submit Attendance</button>
    </form>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST["date"];
    $present = isset($_POST["present"]) ? $_POST["present"] : [];

    foreach ($present as $student_id) {
        $conn->query("INSERT INTO attendance (student_id, date) VALUES ('$student_id', '$date')");
    }
    echo "Attendance marked!";
}
?>
