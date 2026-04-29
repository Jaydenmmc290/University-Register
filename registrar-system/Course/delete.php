<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

if($id <= 0){
	$error = "Invalid Course ID.";
} else {
	$in_use_result = $dbc->query("SELECT COUNT(*) AS total FROM Course_Offering WHERE course_id=$id");
	$in_use_row = $in_use_result ? $in_use_result->fetch_assoc() : ['total' => 0];

	if((int)$in_use_row['total'] > 0){
		$error = "Cannot delete this course because it is used in one or more course offerings.";
	} else {
		$dbc->query("DELETE FROM Course WHERE course_id=$id");
		header("Location: list.php");
		exit;
	}
}
?>

<h2>Delete Course</h2>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<a href="list.php">Back to Courses</a>

<?php include("../includes/footer.php"); ?>
