<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

if($id <= 0){
    $error = "Invalid Department ID.";
} else {
    $in_use_result = $dbc->query("SELECT COUNT(*) AS total FROM Instructor WHERE department_id=$id");
    $in_use_row = $in_use_result ? $in_use_result->fetch_assoc() : ['total' => 0];

    if((int)$in_use_row['total'] > 0){
        $error = "Cannot delete this department because it is assigned to one or more instructors.";
    } else {
        $dbc->query("DELETE FROM Department WHERE department_id=$id");
        header("Location: list.php");
        exit;
    }
}
?>

<h2>Delete Department</h2>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<p><a href="list.php">Back to Departments</a></p>

<?php include("../includes/footer.php"); ?>