<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$grade_parent_table = get_grade_parent_enrollment_table_name($dbc);
$enrollment_table = get_enrollment_table_name($dbc);
$safe_grade_parent_table = str_replace('`', '``', $grade_parent_table);
$safe_enrollment_table = str_replace('`', '``', $enrollment_table);
?>

<?php
$error = "";
$enrollment_id = "";
$grade_letter = "";
$grade_points = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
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
			$enrollment_result = $dbc->query("SELECT enrollment_id FROM `{$safe_enrollment_table}` WHERE enrollment_id=" . (int)$enrollment_id);
			$existing_grade = $dbc->query("SELECT grade_id FROM Grade WHERE enrollment_id=" . (int)$enrollment_id);
		} catch (mysqli_sql_exception $e) {
			$error = "Could not validate enrollment IDs for grading. Check the enrollment table setup.";
		}

		if($error !== ""){
		} elseif(!$enrollment_result || $enrollment_result->num_rows === 0){
			$error = "Enrollment ID not found. Use one of the enrollment IDs listed below.";
		} elseif($existing_grade && $existing_grade->num_rows > 0){
			$error = "Enrollment ID " . (int)$enrollment_id . " already has a grade. Use Edit Grade to change it.";
		} else {
			$safe_grade_letter = $grade_letter === "" ? "NULL" : "'" . $dbc->real_escape_string($grade_letter) . "'";
			$safe_grade_points = number_format((float)$grade_points, 2, '.', '');

			try {
				$dbc->query("INSERT INTO Grade(enrollment_id, grade_letter, grade_points)
				VALUES('" . (int)$enrollment_id . "', $safe_grade_letter, '$safe_grade_points')");
			} catch (mysqli_sql_exception $e) {
				if((int)$e->getCode() === 1062){
					$error = "Enrollment ID " . (int)$enrollment_id . " already has a grade. Use Edit Grade to change it.";
				} elseif((int)$e->getCode() === 1452){
					$enrollment_parent_table = $grade_parent_table;
					$alternate_table_candidates = $enrollment_parent_table === 'Enrollment' ? ['enrollment'] : ['Enrollment'];
					$alternate_enrollment_table = resolve_existing_table_name($dbc, $alternate_table_candidates);

					$parent_has_enrollment = false;
					$alternate_row = null;

					try {
						$safe_parent_table = str_replace('`', '``', $enrollment_parent_table);
						$parent_check = $dbc->query("SELECT enrollment_id FROM `{$safe_parent_table}` WHERE enrollment_id=" . (int)$enrollment_id . " LIMIT 1");
						$parent_has_enrollment = $parent_check && $parent_check->num_rows > 0;
					} catch (mysqli_sql_exception $inner_exception) {
					}

					if(!$parent_has_enrollment && $alternate_enrollment_table !== null){
						try {
							$safe_alternate_table = str_replace('`', '``', $alternate_enrollment_table);
							$alternate_result = $dbc->query("SELECT enrollment_id, student_id, offering_id FROM `{$safe_alternate_table}` WHERE enrollment_id=" . (int)$enrollment_id . " LIMIT 1");
							$alternate_row = $alternate_result ? $alternate_result->fetch_assoc() : null;
						} catch (mysqli_sql_exception $inner_exception) {
						}
					}

					if($parent_has_enrollment){
						$error = "Could not add grade due to a foreign key mismatch. Enrollment ID " . (int)$enrollment_id . " exists in " . htmlspecialchars($enrollment_parent_table) . " but Grade insert still failed.";
					} elseif($alternate_row){
						try {
							$safe_parent_table = str_replace('`', '``', $enrollment_parent_table);
							$dbc->query("INSERT INTO `{$safe_parent_table}`(enrollment_id, student_id, offering_id) VALUES('" . (int)$alternate_row['enrollment_id'] . "', '" . (int)$alternate_row['student_id'] . "', '" . (int)$alternate_row['offering_id'] . "')");
							$dbc->query("INSERT INTO Grade(enrollment_id, grade_letter, grade_points)
							VALUES('" . (int)$enrollment_id . "', $safe_grade_letter, '$safe_grade_points')");
						} catch (mysqli_sql_exception $retry_exception) {
							$error = "Could not add grade. Enrollment ID " . (int)$enrollment_id . " is not valid in the grade parent table " . htmlspecialchars($enrollment_parent_table) . ".";
						}
					} else {
						$error = "Could not add grade. Enrollment ID " . (int)$enrollment_id . " is not valid in the grade parent table " . htmlspecialchars($enrollment_parent_table) . ".";
					}
				} else {
					$error = "Could not add grade: " . htmlspecialchars($e->getMessage());
				}
			}

			if($error === ""){
				header("Location: list.php");
				exit;
			}
		}
	}
}

$enrollments = null;
try {
	$enrollments = $dbc->query("SELECT e.enrollment_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, COALESCE(c.course_name, 'Unknown course') AS course_name FROM `{$safe_enrollment_table}` e INNER JOIN `{$safe_grade_parent_table}` gp ON gp.enrollment_id = e.enrollment_id LEFT JOIN Student s ON e.student_id = s.student_id LEFT JOIN Course_Offering co ON e.offering_id = co.offering_id LEFT JOIN Course c ON co.course_id = c.course_id LEFT JOIN Grade g ON e.enrollment_id = g.enrollment_id WHERE g.enrollment_id IS NULL ORDER BY e.enrollment_id");
} catch (mysqli_sql_exception $e) {
	try {
		$enrollments = $dbc->query("SELECT e.enrollment_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, COALESCE(c.course_name, 'Unknown course') AS course_name FROM `{$safe_enrollment_table}` e LEFT JOIN Student s ON e.student_id = s.student_id LEFT JOIN Course_Offering co ON e.offering_id = co.offering_id LEFT JOIN Course c ON co.course_id = c.course_id LEFT JOIN Grade g ON e.enrollment_id = g.enrollment_id WHERE g.enrollment_id IS NULL ORDER BY e.enrollment_id");
	} catch (mysqli_sql_exception $fallback_exception) {
		if($error === ""){
			$error = "Could not load available enrollments. Check the enrollment table setup.";
		}
	}
}
?>

<h2>Add Grade</h2>

<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
Enrollment ID: <input name="enrollment_id" type="number" value="<?= htmlspecialchars($enrollment_id) ?>"><br>
Grade Letter: <input name="grade_letter" maxlength="2" value="<?= htmlspecialchars($grade_letter) ?>" placeholder="A, B+, C-"><br>
Grade Points: <input name="grade_points" value="<?= htmlspecialchars($grade_points) ?>" placeholder="4.00"><br><br>
<button>Add Grade</button>
</form>

<?php if($enrollments && $enrollments->num_rows > 0): ?>
<h3>Available Enrollments</h3>
<ul>
	<?php while($enrollment = $enrollments->fetch_assoc()): ?>
		<li><?= $enrollment['enrollment_id'] ?> - <?= htmlspecialchars($enrollment['student_name'] ?? 'Unknown student') ?> (<?= htmlspecialchars($enrollment['course_name']) ?>)</li>
	<?php endwhile; ?>
</ul>
<?php elseif($enrollments): ?>
<p>All enrollments already have grade records.</p>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>