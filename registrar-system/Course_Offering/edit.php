<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $dbc->query("SELECT * FROM Course_Offering WHERE offering_id=$id");
$row = $result ? $result->fetch_assoc() : null;
$error = "";

if(!$row){
	echo "<p>Offering not found.</p>";
	include("../includes/footer.php");
	exit;
}

if($_POST){
	$course_id = trim($_POST['course_id']);
	$instructor_id = trim($_POST['instructor_id']);
	$classroom_id = trim($_POST['classroom_id']);
	$semester = trim($_POST['semester']);
	$year = trim($_POST['year']);

	if($course_id === "" || !ctype_digit($course_id)){
		$error = "Course ID must be a valid number.";
	} elseif($instructor_id === "" || !ctype_digit($instructor_id)){
		$error = "Instructor ID must be a valid number.";
	} elseif($classroom_id === "" || !ctype_digit($classroom_id)){
		$error = "Classroom ID must be a valid number.";
	} elseif($semester === ""){
		$error = "Semester is required.";
	} elseif($year === "" || !ctype_digit($year)){
		$error = "Year must be a valid number.";
	} else {
		$course_check = $dbc->query("SELECT course_id FROM Course WHERE course_id=" . (int)$course_id);
		$instructor_check = $dbc->query("SELECT instructor_id FROM Instructor WHERE instructor_id=" . (int)$instructor_id);
		$classroom_check = $dbc->query("SELECT classroom_id FROM Classroom WHERE classroom_id=" . (int)$classroom_id);

		if(!$course_check || $course_check->num_rows === 0){
			$error = "Course ID not found. Use one of the valid course IDs listed below.";
		} elseif(!$instructor_check || $instructor_check->num_rows === 0){
			$error = "Instructor ID not found. Use one of the valid instructor IDs listed below.";
		} elseif(!$classroom_check || $classroom_check->num_rows === 0){
			$error = "Classroom ID not found. Use one of the valid classroom IDs listed below.";
		} else {
			$safe_semester = $dbc->real_escape_string($semester);

			$dbc->query("UPDATE Course_Offering SET
			course_id='" . (int)$course_id . "', instructor_id='" . (int)$instructor_id . "', classroom_id='" . (int)$classroom_id . "', semester='$safe_semester', year='" . (int)$year . "'
			WHERE offering_id=$id");

			header("Location: list.php");
			exit;
		}
	}

	$row['course_id'] = $course_id;
	$row['instructor_id'] = $instructor_id;
	$row['classroom_id'] = $classroom_id;
	$row['semester'] = $semester;
	$row['year'] = $year;
}

$courses = $dbc->query("SELECT course_id, course_name FROM Course ORDER BY course_id");
$instructors = $dbc->query("SELECT instructor_id, first_name, last_name FROM Instructor ORDER BY instructor_id");
$classrooms = $dbc->query("SELECT classroom_id, building, room_number, capacity FROM Classroom ORDER BY building, room_number");
?>

<h2>Edit Course Offering</h2>

<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
Course ID: <input name="course_id" type="number" value="<?= htmlspecialchars($row['course_id']) ?>"><br>
Instructor ID: <input name="instructor_id" type="number" value="<?= htmlspecialchars($row['instructor_id']) ?>"><br>
Classroom ID: <input name="classroom_id" type="number" value="<?= htmlspecialchars($row['classroom_id']) ?>"><br>
Semester: <input name="semester" value="<?= htmlspecialchars($row['semester']) ?>"><br>
Year: <input name="year" type="number" value="<?= htmlspecialchars($row['year']) ?>"><br><br>
<button>Update Offering</button>
</form>

<?php if($courses && $courses->num_rows > 0): ?>
<h3>Available Courses</h3>
<ul>
	<?php while($course = $courses->fetch_assoc()): ?>
		<li><?= $course['course_id'] ?> - <?= htmlspecialchars($course['course_name']) ?></li>
	<?php endwhile; ?>
</ul>
<?php endif; ?>

<?php if($instructors && $instructors->num_rows > 0): ?>
<h3>Available Instructors</h3>
<ul>
	<?php while($instructor = $instructors->fetch_assoc()): ?>
		<li><?= $instructor['instructor_id'] ?> - <?= htmlspecialchars($instructor['last_name']) ?>, <?= htmlspecialchars($instructor['first_name']) ?></li>
	<?php endwhile; ?>
</ul>
<?php endif; ?>

<?php if($classrooms && $classrooms->num_rows > 0): ?>
<h3>Available Classrooms</h3>
<ul>
	<?php while($classroom = $classrooms->fetch_assoc()): ?>
		<li><?= $classroom['classroom_id'] ?> - <?= htmlspecialchars($classroom['building']) ?> <?= htmlspecialchars($classroom['room_number']) ?> (Capacity: <?= $classroom['capacity'] ?>)</li>
	<?php endwhile; ?>
</ul>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>