<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

if($id <= 0){
	$error = "Invalid Classroom ID.";
} else {
	try {
		$dbc->query("DELETE FROM Classroom WHERE classroom_id=$id");
		header("Location: list.php");
		exit;
	} catch (mysqli_sql_exception $e) {
		$error = "Could not delete classroom. It may be linked to course offerings.";
	}
}
?>

<h2>Delete Classroom</h2>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<p><a href="list.php">Back to Classrooms</a></p>

<?php include("../includes/footer.php"); ?>