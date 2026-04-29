<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php $enrollment_table = get_enrollment_table_name($dbc); ?>

<h2>Grades</h2>
<a href="add.php">Add Grade</a>

<table border="1">
<tr><th>Grade ID</th><th>Enrollment ID</th><th>Student</th><th>Course</th><th>Grade Letter</th><th>Grade Points</th><th>Actions</th></tr>

<?php
$sql = "
SELECT
	g.grade_id,
	g.enrollment_id,
	CONCAT(s.first_name, ' ', s.last_name) AS student_name,
	COALESCE(c.course_name, 'Unknown course') AS course_name,
	g.grade_letter,
	g.grade_points
FROM Grade g
LEFT JOIN {$enrollment_table} e ON g.enrollment_id = e.enrollment_id
LEFT JOIN Student s ON e.student_id = s.student_id
LEFT JOIN Course_Offering co ON e.offering_id = co.offering_id
LEFT JOIN Course c ON co.course_id = c.course_id
ORDER BY g.grade_id
";

$res = $dbc->query($sql);

if($res){
	while($row = $res->fetch_assoc()){
		echo "<tr>
		<td>{$row['grade_id']}</td>
		<td>{$row['enrollment_id']}</td>
		<td>" . htmlspecialchars($row['student_name'] ?? 'Unknown student') . "</td>
		<td>" . htmlspecialchars($row['course_name']) . "</td>
		<td>" . htmlspecialchars($row['grade_letter'] ?? 'Not set') . "</td>
		<td>{$row['grade_points']}</td>
		<td>
		<a href='edit.php?id={$row['grade_id']}'>Edit</a> |
		<a href='delete.php?id={$row['grade_id']}'>Delete</a>
		</td>
		</tr>";
	}
}
?>
</table>

<?php include("../includes/footer.php"); ?>