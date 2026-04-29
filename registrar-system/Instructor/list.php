<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<h2>Instructors</h2>
<a href="add.php">Add instructor</a>

<table border="1">
<tr>
    <th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Department ID</th><th>Actions</th>
</tr>

<?php
$result = $dbc->query("SELECT * FROM Instructor");

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['instructor_id']}</td>
        <td>{$row['first_name']}</td>
        <td>{$row['last_name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['department_id']}</td>
        <td>
            <a href='edit.php?id={$row['instructor_id']}'>Edit</a> |
            <a href='delete.php?id={$row['instructor_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

<?php include("../includes/footer.php"); ?>