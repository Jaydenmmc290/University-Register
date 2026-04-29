<?php
require_once(__DIR__ . "/../config/mysqli_connect.php");

$enrollment_table = get_enrollment_table_name($dbc);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Roster Report</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="report-container">
    <div class="back-link">
        <a href="../index.php">← Back to Dashboard</a>
    </div>
    <h2>Course Roster</h2>

<?php
$sql = "
SELECT CONCAT(s.first_name, ' ', s.last_name) AS student, COALESCE(c.course_name, 'Missing course') AS course, COALESCE(o.semester, 'Missing offering') AS semester, o.year
FROM {$enrollment_table} e
JOIN Student s ON e.student_id = s.student_id
LEFT JOIN Course_Offering o ON e.offering_id = o.offering_id
LEFT JOIN Course c ON o.course_id = c.course_id
ORDER BY c.course_name, s.last_name, s.first_name
";

$result = $dbc->query($sql);

if (!$result) {
    die("Query failed: " . $dbc->error);
}

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>Course</th>
            <th>Semester</th>
            <th>Year</th>
            <th>Student</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['course']}</td>
                <td>{$row['semester']}</td>
                <td>{$row['year']}</td>
                <td>{$row['student']}</td>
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