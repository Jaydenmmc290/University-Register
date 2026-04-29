<?php
require_once(__DIR__ . "/../config/mysqli_connect.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teaching Schedule Report</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="report-container">
    <div class="back-link">
        <a href="../index.php">← Back to Dashboard</a>
    </div>
    <h2>Teaching Schedule</h2>

<?php
$sql = "
SELECT CONCAT(i.first_name, ' ', i.last_name) AS instructor, c.course_name AS course, o.semester, o.year
FROM Course_Offering o
JOIN Instructor i ON o.instructor_id = i.instructor_id
JOIN Course c ON o.course_id = c.course_id
ORDER BY i.last_name, i.first_name
";

$result = $dbc->query($sql);

if (!$result) {
    die("Query failed: " . $dbc->error);
}

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>Instructor</th>
            <th>Course</th>
            <th>Semester</th>
            <th>Year</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['instructor']}</td>
                <td>{$row['course']}</td>
                <td>{$row['semester']}</td>
                <td>{$row['year']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No records found.";
}
?>
</div>

</body>
</html>