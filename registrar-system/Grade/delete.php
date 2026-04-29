<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

if($id <= 0){
	$error = "Invalid Grade ID.";
} else {
	$dbc->query("DELETE FROM Grade WHERE grade_id=$id");
	header("Location: list.php");
	exit;
}
?>

<h2>Delete Grade</h2>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<p><a href="list.php">Back to Grades</a></p>

<?php include("../includes/footer.php"); ?>