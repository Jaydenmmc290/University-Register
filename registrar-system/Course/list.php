<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<h2>Courses</h2>
<a href="add.php">Add Course</a>

<table border="1">
<tr>
	<th>ID</th><th>Course Name</th><th>Actions</th>
</tr>

<?php
$result = $dbc->query("SELECT course_id, course_name FROM Course ORDER BY course_id");

if($result){
	while($row = $result->fetch_assoc()){
		echo "<tr>
			<td>{$row['course_id']}</td>
			<td>" . htmlspecialchars($row['course_name']) . "</td>
			<td>
				<a href='edit.php?id={$row['course_id']}'>Edit</a> |
				<a href='delete.php?id={$row['course_id']}'>Delete</a>
			</td>
		</tr>";
	}
}
?>
</table>

<?php include("../includes/footer.php"); ?>
