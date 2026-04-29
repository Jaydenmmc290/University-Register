<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$error = "";
$course_name = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
	$course_name = trim($_POST['course_name']);

	if($course_name === ""){
		$error = "Course name is required.";
	} else {
		$safe_name = $dbc->real_escape_string($course_name);
		$dbc->query("INSERT INTO Course (course_name) VALUES ('$safe_name')");
		header("Location: list.php");
		exit;
	}
}
?>

<h2>Add Course</h2>
<form method="POST">
<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
Course Name: <input name="course_name" value="<?= htmlspecialchars($course_name) ?>"><br><br>
<button>Add</button>
</form>

<?php include("../includes/footer.php"); ?>
