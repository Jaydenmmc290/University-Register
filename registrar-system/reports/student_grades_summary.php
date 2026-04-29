<?php
require_once(__DIR__ . "/../config/mysqli_connect.php");

$enrollment_table = get_enrollment_table_name($dbc);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Grades Summary</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="report-container">
    <div class="back-link">
        <a href="../index.php">← Back to Dashboard</a>
    </div>

    <h2>Student Grades Summary</h2>
    <p>Click on a student name to view their detailed grades and average.</p>

    <?php
    // Get all students with their grade averages
    $sql = "
    SELECT 
        s.student_id,
        CONCAT(s.first_name, ' ', s.last_name) AS student_name,
        COUNT(DISTINCT e.enrollment_id) AS total_courses,
        COUNT(DISTINCT CASE WHEN g.grade_points IS NOT NULL THEN e.enrollment_id END) AS courses_with_grades,
        ROUND(AVG(CASE WHEN g.grade_points IS NOT NULL THEN g.grade_points END), 2) AS avg_grade_points
    FROM Student s
    LEFT JOIN {$enrollment_table} e ON s.student_id = e.student_id
    LEFT JOIN Grade g ON e.enrollment_id = g.enrollment_id
    GROUP BY s.student_id, s.first_name, s.last_name
    ORDER BY s.last_name, s.first_name
    ";

    $result = $dbc->query($sql);

    if (!$result) {
        die("Query failed: " . $dbc->error);
    }

    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='8'>";
        echo "<tr>
                <th>Student Name</th>
                <th>Total Courses</th>
                <th>Courses with Grades</th>
                <th>Average Grade Points</th>
                <th>Action</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            $avg_grade = $row['avg_grade_points'] ?? 0;
            $avg_display = !empty($row['avg_grade_points']) ? htmlspecialchars($row['avg_grade_points']) : '<span class="no-grade">No grades yet</span>';

            echo "<tr>
                    <td>" . htmlspecialchars($row['student_name']) . "</td>
                    <td>" . htmlspecialchars($row['total_courses']) . "</td>
                    <td>" . htmlspecialchars($row['courses_with_grades']) . "</td>
                    <td>" . $avg_display . "</td>
                    <td><a href='student_grades_detail.php?student_id=" . htmlspecialchars($row['student_id']) . "' class='detail-link'>View Details</a></td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No students found in the system.</p>";
    }
    ?>
</div>

</body>
</html>
