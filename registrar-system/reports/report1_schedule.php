<?php
require_once(__DIR__ . "/../config/mysqli_connect.php");

$enrollment_table = get_enrollment_table_name($dbc);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Schedule Report</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="report-container">
    <div class="back-link">
        <a href="../index.php">← Back to Dashboard</a>
    </div>
    <h2>Student Schedule</h2>

<?php
$sql = "
SELECT 
    s.student_id,
    CONCAT(s.first_name, ' ', s.last_name) AS name,
    COALESCE(c.course_name, 'Missing course') AS course_name,
    COALESCE(co.semester, 'Missing offering') AS semester,
    co.year
FROM {$enrollment_table} e
JOIN Student s ON e.student_id = s.student_id
LEFT JOIN Course_Offering co ON e.offering_id = co.offering_id
LEFT JOIN Course c ON co.course_id = c.course_id
ORDER BY s.last_name, s.first_name, c.course_name
";

$result = $dbc->query($sql);

if (!$result) {
    die("Query failed: " . $dbc->error);
}

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Course Name</th>
            <th>Semester</th>
            <th>Year</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['student_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['course_name']}</td>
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