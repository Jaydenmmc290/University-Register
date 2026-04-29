<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php $enrollment_table = get_enrollment_table_name($dbc); ?>

<h2>Enrollments</h2>
<a href="add.php">Add Enrollment</a>

<table border="1">
<tr>
<th>ID</th><th>Student</th><th>Offering</th><th>Grade</th><th>Action</th>
</tr>

<?php
$sql = "
SELECT e.enrollment_id, CONCAT(s.first_name, ' ', s.last_name) AS student, e.offering_id, g.grade_letter, g.grade_points
FROM {$enrollment_table} e
JOIN Student s ON e.student_id=s.student_id
LEFT JOIN Grade g ON e.enrollment_id = g.enrollment_id
";

$res=$dbc->query($sql);

while($r=$res->fetch_assoc()){
	$grade_display = $r['grade_letter'] ? $r['grade_letter'] . ' (' . $r['grade_points'] . ')' : 'Not assigned';
echo "<tr>
<td>{$r['enrollment_id']}</td>
<td>{$r['student']}</td>
<td>{$r['offering_id']}</td>
<td>" . htmlspecialchars($grade_display) . "</td>
<td>
<a href='delete.php?id={$r['enrollment_id']}'>Delete</a>
</td>
</tr>";
}
?>
</table>

<?php include("../includes/footer.php"); ?>