<?php
require_once(__DIR__ . "/../config/mysqli_connect.php");

$enrollment_table = get_enrollment_table_name($dbc);
$student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Grade Detail Report</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="report-container">
    <div class="back-link">
        <a href="student_grades_summary.php">← Back to Student List</a>
    </div>

    <?php
    if ($student_id === 0) {
        echo "<p>No student selected. <a href='student_grades_summary.php'>Select a student</a></p>";
    } else {
        // Get student info
        $student_sql = "SELECT student_id, first_name, last_name FROM Student WHERE student_id = $student_id LIMIT 1";
        $student_result = $dbc->query($student_sql);

        if ($student_result && $student_result->num_rows > 0) {
            $student = $student_result->fetch_assoc();
            $student_name = $student['first_name'] . ' ' . $student['last_name'];

            echo "<div class='student-header'>";
            echo "<h2>Grade Detail Report</h2>";
            echo "<p><strong>Student:</strong> " . htmlspecialchars($student_name) . "</p>";
            echo "<p><strong>Student ID:</strong> " . htmlspecialchars($student_id) . "</p>";
            echo "</div>";

            // Get all grades for this student with course info
            $grades_sql = "
            SELECT 
                c.course_name,
                c.course_id,
                o.semester,
                o.year,
                g.grade_letter,
                g.grade_points,
                COALESCE(g.grade_points, 0) AS grade_value
            FROM {$enrollment_table} e
            JOIN Course_Offering o ON e.offering_id = o.offering_id
            JOIN Course c ON o.course_id = c.course_id
            LEFT JOIN Grade g ON e.enrollment_id = g.enrollment_id
            WHERE e.student_id = $student_id
            ORDER BY o.year DESC, o.semester DESC, c.course_name
            ";

            $grades_result = $dbc->query($grades_sql);

            if (!$grades_result) {
                die("Query failed: " . $dbc->error);
            }

            if ($grades_result->num_rows > 0) {
                // Calculate average
                $total_points = 0;
                $grade_count = 0;
                $grades_data = [];

                while ($row = $grades_result->fetch_assoc()) {
                    $grades_data[] = $row;
                    if ($row['grade_points'] !== null) {
                        $total_points += $row['grade_points'];
                        $grade_count++;
                    }
                }

                $average_grade = $grade_count > 0 ? round($total_points / $grade_count, 2) : 0;

                // Display average
                echo "<div class='grade-summary'>";
                echo "<h3>Grade Summary</h3>";
                echo "<p><strong>Total Courses:</strong> " . count($grades_data) . "</p>";
                echo "<p><strong>Courses with Grades:</strong> " . $grade_count . "</p>";
                echo "<p><strong>Average Grade Points:</strong> <strong style='color: #007bff; font-size: 1.2em;'>" . $average_grade . "</strong></p>";
                echo "</div>";

                // Display detailed table
                echo "<table border='1' cellpadding='8'>";
                echo "<tr>
                        <th>Course Name</th>
                        <th>Semester</th>
                        <th>Year</th>
                        <th>Grade Letter</th>
                        <th>Grade Points</th>
                      </tr>";

                foreach ($grades_data as $row) {
                    $grade_letter = !empty($row['grade_letter']) ? htmlspecialchars($row['grade_letter']) : 'Not assigned';
                    $grade_points = !empty($row['grade_points']) ? htmlspecialchars($row['grade_points']) : 'Not assigned';

                    echo "<tr>
                            <td>" . htmlspecialchars($row['course_name']) . "</td>
                            <td>" . htmlspecialchars($row['semester'] ?? 'Unknown') . "</td>
                            <td>" . htmlspecialchars($row['year'] ?? 'Unknown') . "</td>
                            <td>" . $grade_letter . "</td>
                            <td>" . $grade_points . "</td>
                          </tr>";
                }

                echo "</table>";
            } else {
                echo "<p>No enrollment records found for this student.</p>";
            }
        } else {
            echo "<p>Student not found.</p>";
        }
    }
    ?>
</div>

</body>
</html>
