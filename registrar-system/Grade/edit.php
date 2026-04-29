<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php $enrollment_table = get_grade_parent_enrollment_table_name($dbc); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $dbc->query("SELECT * FROM Grade WHERE grade_id=$id");
$row = $result ? $result->fetch_assoc() : null;
$error = "";

if(!$row){
	echo "<p>Grade record not found.</p>";
	include("../includes/footer.php");
	exit;
}

if($_POST){
	$enrollment_id = trim($_POST['enrollment_id']);
	$grade_letter = strtoupper(trim($_POST['grade_letter']));
	$grade_points = trim($_POST['grade_points']);

	if($enrollment_id === "" || !ctype_digit($enrollment_id)){
		$error = "Enrollment ID must be a valid number.";
	} elseif($grade_letter !== "" && !preg_match('/^[A-F][+-]?$/', $grade_letter)){
		$error = "Grade letter must be blank or a valid value like A, B+, or C-.";
	} elseif($grade_points === "" || !preg_match('/^\d+(\.\d{1,2})?$/', $grade_points)){
		$error = "Grade points must be a valid number with up to 2 decimal places.";
	} elseif((float)$grade_points < 0 || (float)$grade_points > 4.00){
		$error = "Grade points must be between 0.00 and 4.00.";
	} else {
		$enrollment_result = null;
		$existing_grade = null;

		try {
			$enrollment_result = $dbc->query("SELECT enrollment_id FROM {$enrollment_table} WHERE enrollment_id=" . (int)$enrollment_id);
			$existing_grade = $dbc->query("SELECT grade_id FROM Grade WHERE enrollment_id=" . (int)$enrollment_id . " AND grade_id <> $id");
		} catch (mysqli_sql_exception $e) {
			$error = "Could not validate enrollment IDs for grading. Check the enrollment table setup.";
		}

		if($error !== ""){
		} elseif(!$enrollment_result || $enrollment_result->num_rows === 0){
			$error = "Enrollment ID not found. Use one of the enrollment IDs listed below.";
		} elseif($existing_grade && $existing_grade->num_rows > 0){
			$error = "That enrollment already has another grade record.";
		} else {
			$safe_grade_letter = $grade_letter === "" ? "NULL" : "'" . $dbc->real_escape_string($grade_letter) . "'";
			$safe_grade_points = number_format((float)$grade_points, 2, '.', '');

			try {
				$dbc->query("UPDATE Grade SET
				enrollment_id='" . (int)$enrollment_id . "', grade_letter=$safe_grade_letter, grade_points='$safe_grade_points'
				WHERE grade_id=$id");
			} catch (mysqli_sql_exception $e) {
				$error = "Could not update grade. Enrollment ID " . (int)$enrollment_id . " is not valid in the grade parent table " . htmlspecialchars($enrollment_table) . ".";
			}

			if($error === ""){
				header("Location: list.php");
				exit;
			}
		}
	}

	$row['enrollment_id'] = $enrollment_id;
	$row['grade_letter'] = $grade_letter;
	$row['grade_points'] = $grade_points;
}

$enrollments = null;
try {
	$enrollments = $dbc->query("SELECT e.enrollment_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, COALESCE(c.course_name, 'Unknown course') AS course_name FROM {$enrollment_table} e LEFT JOIN Student s ON e.student_id = s.student_id LEFT JOIN Course_Offering co ON e.offering_id = co.offering_id LEFT JOIN Course c ON co.course_id = c.course_id ORDER BY e.enrollment_id");
} catch (mysqli_sql_exception $e) {
	if($error === ""){
		$error = "Could not load available enrollments. Check the enrollment table setup.";
	}
}
?>

<h2>Edit Grade</h2>

<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
Enrollment ID: <input name="enrollment_id" type="number" value="<?= htmlspecialchars($row['enrollment_id']) ?>"><br>
Grade Letter: <input name="grade_letter" maxlength="2" value="<?= htmlspecialchars($row['grade_letter']) ?>"><br>
Grade Points: <input name="grade_points" value="<?= htmlspecialchars($row['grade_points']) ?>"><br><br>
<button>Update Grade</button>
</form>

<?php if($enrollments && $enrollments->num_rows > 0): ?>
<h3>Available Enrollments</h3>
<ul>
	<?php while($enrollment = $enrollments->fetch_assoc()): ?>
		<li><?= $enrollment['enrollment_id'] ?> - <?= htmlspecialchars($enrollment['student_name'] ?? 'Unknown student') ?> (<?= htmlspecialchars($enrollment['course_name']) ?>)</li>
	<?php endwhile; ?>
</ul>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>