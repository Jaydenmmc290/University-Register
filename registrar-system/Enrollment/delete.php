<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php $enrollment_table = get_enrollment_table_name($dbc); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

if($id <= 0){
	$error = "Invalid Enrollment ID.";
} else {
	try {
		$dbc->query("DELETE FROM {$enrollment_table} WHERE enrollment_id=$id");
		header("Location: list.php");
		exit;
	} catch (mysqli_sql_exception $e) {
		$error = "Could not delete enrollment. Delete the related grade first.";
	}
}
?>

<h2>Delete Enrollment</h2>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<p><a href="list.php">Back to Enrollments</a></p>

<?php include("../includes/footer.php"); ?>