<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<h2>Students</h2>
<a href="add.php">Add Student</a>

<table border="1">
<tr>
    <th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Major</th><th>Actions</th>
</tr>

<?php
$result = $dbc->query("SELECT * FROM Student");

while($row = $result->fetch_assoc()){
echo "<tr>
<td>{$row['student_id']}</td>
<td>{$row['first_name']}</td>
<td>{$row['last_name']}</td>
<td>{$row['email']}</td>
<td>{$row['major']}</td>
<td>
<a href='edit.php?id={$row['student_id']}'>Edit</a> |
<a href='delete.php?id={$row['student_id']}'>Delete</a>
</td>
</tr>";
}
?>
</table>

<?php include("../includes/footer.php"); ?>