<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<h2>Course Offerings</h2>
<a href="add.php">Add Offering</a>

<table border="1">
<tr><th>Offering ID</th><th>Course</th><th>Instructor</th><th>Classroom</th><th>Semester</th><th>Year</th><th>Actions</th></tr>

<?php
$res = $dbc->query("SELECT
	co.offering_id,
	c.course_name,
	CONCAT(i.first_name, ' ', i.last_name) AS instructor_name,
	cl.building,
	cl.room_number,
	co.semester,
	co.year
FROM Course_Offering co
LEFT JOIN Course c ON co.course_id = c.course_id
LEFT JOIN Instructor i ON co.instructor_id = i.instructor_id
	LEFT JOIN Classroom cl ON co.classroom_id = cl.classroom_id
ORDER BY co.offering_id");

if($res){
	while($r=$res->fetch_assoc()){
	$classroom_name = ($r['building'] && $r['room_number'])
		? $r['building'] . ' ' . $r['room_number']
		: 'Unassigned';
	echo "<tr>
	<td>{$r['offering_id']}</td>
	<td>" . htmlspecialchars($r['course_name'] ?? 'Unknown course') . "</td>
	<td>" . htmlspecialchars($r['instructor_name'] ?? 'Unknown instructor') . "</td>
	<td>" . htmlspecialchars($classroom_name) . "</td>
	<td>" . htmlspecialchars($r['semester']) . "</td>
	<td>{$r['year']}</td>
	<td>
	<a href='edit.php?id={$r['offering_id']}'>Edit</a> |
	<a href='delete.php?id={$r['offering_id']}'>Delete</a>
	</td>
	</tr>";
	}
}
?>
</table>

<?php include("../includes/footer.php"); ?>