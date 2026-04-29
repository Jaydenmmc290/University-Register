<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

if($id <= 0){
	$error = "Invalid Offering ID.";
} else {
	try {
		$dbc->query("DELETE FROM Course_Offering WHERE offering_id=$id");
		header("Location: list.php");
		exit;
	} catch (mysqli_sql_exception $e) {
		$error = "Could not delete offering. It may be linked to enrollments.";
	}
}
?>

<h2>Delete Course Offering</h2>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<p><a href="list.php">Back to Course Offerings</a></p>

<?php include("../includes/footer.php"); ?>