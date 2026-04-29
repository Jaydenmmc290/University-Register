<?php
require_once(__DIR__ . "/../config/mysqli_connect.php");

$enrollment_table = get_enrollment_table_name($dbc);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Grades Report</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="report-container">
    <div class="back-link">
        <a href="../index.php">← Back to Dashboard</a>
    </div>
    <h2>Student Grades</h2>

<?php
$sql = "
SELECT CONCAT(s.first_name, ' ', s.last_name) AS name, COALESCE(c.course_name, 'Missing course') AS course_name, g.grade_letter, g.grade_points
FROM {$enrollment_table} e
JOIN Student s ON e.student_id = s.student_id
LEFT JOIN Course_Offering o ON e.offering_id = o.offering_id
LEFT JOIN Course c ON o.course_id = c.course_id
LEFT JOIN Grade g ON e.enrollment_id = g.enrollment_id
ORDER BY s.last_name, s.first_name, c.course_name
";

$result = $dbc->query($sql);

if (!$result) {
    die("Query failed: " . $dbc->error);
}

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>Student Name</th>
            <th>Course Name</th>
                        <th>Grade Letter</th>
                        <th>Grade Points</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                                <td>" . htmlspecialchars($row['name']) . "</td>
                                <td>" . htmlspecialchars($row['course_name']) . "</td>
                                <td>" . htmlspecialchars($row['grade_letter'] ?? 'Not assigned') . "</td>
                                <td>" . htmlspecialchars($row['grade_points'] ?? 'Not assigned') . "</td>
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