<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<h2>Classrooms</h2>
<a href="add.php">Add Classroom</a>

<table border="1">
<tr><th>Classroom ID</th><th>Building</th><th>Room Number</th><th>Capacity</th><th>Actions</th></tr>

<?php
$res = $dbc->query("SELECT classroom_id, building, room_number, capacity FROM Classroom ORDER BY building, room_number");

if($res){
	while($row = $res->fetch_assoc()){
		echo "<tr>
		<td>{$row['classroom_id']}</td>
		<td>" . htmlspecialchars($row['building']) . "</td>
		<td>" . htmlspecialchars($row['room_number']) . "</td>
		<td>{$row['capacity']}</td>
		<td>
		<a href='edit.php?id={$row['classroom_id']}'>Edit</a> |
		<a href='delete.php?id={$row['classroom_id']}'>Delete</a>
		</td>
		</tr>";
	}
}
?>
</table>

<?php include("../includes/footer.php"); ?>