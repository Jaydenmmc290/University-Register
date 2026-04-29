<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<h2>Departments</h2>
<a href="add.php">Add department</a>

<table border="1">
<tr>
    <th>ID</th><th>Department Name</th><th>Actions</th>
</tr>

<?php
$result = $dbc->query("SELECT department_id, department_name FROM Department ORDER BY department_id");

if($result){
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['department_id']}</td>
            <td>" . htmlspecialchars($row['department_name']) . "</td>
            <td>
                <a href='edit.php?id={$row['department_id']}'>Edit</a> |
                <a href='delete.php?id={$row['department_id']}'>Delete</a>
            </td>
        </tr>";
    }
}
?>
</table>

<?php include("../includes/footer.php"); ?>