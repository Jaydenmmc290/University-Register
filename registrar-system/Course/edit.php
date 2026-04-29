<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $dbc->query("SELECT course_id, course_name FROM Course WHERE course_id=$id");
$row = $result ? $result->fetch_assoc() : null;
$error = "";

if(!$row){
	echo "<p>Course not found.</p>";
	include("../includes/footer.php");
	exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
	$course_name = trim($_POST['course_name']);

	if($course_name === ""){
		$error = "Course name is required.";
	} else {
		$safe_name = $dbc->real_escape_string($course_name);
		$dbc->query("UPDATE Course SET course_name='$safe_name' WHERE course_id=$id");
		header("Location: list.php");
		exit;
	}

	$row['course_name'] = $course_name;
}
?>

<h2>Edit Course</h2>
<form method="POST">
<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
Course Name: <input name="course_name" value="<?= htmlspecialchars($row['course_name']) ?>"><br><br>
<button>Update</button>
</form>

<?php include("../includes/footer.php"); ?>
