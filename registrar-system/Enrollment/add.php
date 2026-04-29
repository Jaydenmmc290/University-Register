<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php $enrollment_table = get_enrollment_table_name($dbc); ?>

<?php
$error = "";
$student_id = "";
$offering_id = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $student_id = trim($_POST['student_id']);
    $offering_id = trim($_POST['offering_id']);

    if($student_id === "" || !ctype_digit($student_id)){
        $error = "Student ID must be a valid number.";
    } elseif($offering_id === "" || !ctype_digit($offering_id)){
        $error = "Offering ID must be a valid number.";
    } else {
        $student_result = $dbc->query("SELECT student_id FROM Student WHERE student_id=" . (int)$student_id);
        $offering_result = $dbc->query("SELECT offering_id FROM Course_Offering WHERE offering_id=" . (int)$offering_id);

        if(!$student_result || $student_result->num_rows === 0){
            $error = "Student ID not found. Use one of the student IDs listed below.";
        } elseif(!$offering_result || $offering_result->num_rows === 0){
            $error = "Offering ID not found. Use one of the offering IDs listed below.";
        } else {
            try {
                $dbc->query("INSERT INTO {$enrollment_table}(student_id,offering_id) VALUES('" . (int)$student_id . "','" . (int)$offering_id . "')");
                header("Location: list.php");
                exit;
            } catch (mysqli_sql_exception $e) {
                $error = "Could not add enrollment: " . $e->getMessage();
            }
        }
    }
}

$students = $dbc->query("SELECT student_id, first_name, last_name FROM Student ORDER BY student_id");
$offerings = $dbc->query("SELECT co.offering_id, c.course_name, co.semester, co.year FROM Course_Offering co LEFT JOIN Course c ON co.course_id = c.course_id ORDER BY co.offering_id");
?>

<h2>Add Enrollment</h2>
<p>Need an Offering ID? Add one in <a href="../Course_Offering/add.php">Course Offerings</a>, then choose from Available Offerings below.</p>

<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
    Student ID: <input name="student_id" type="number" value="<?= htmlspecialchars($student_id) ?>"><br>
    Offering ID: <input name="offering_id" type="number" value="<?= htmlspecialchars($offering_id) ?>"><br><br>

    <button type="submit">Add Enrollment</button>
</form>

<?php if($students && $students->num_rows > 0): ?>
<h3>Available Students</h3>
<ul>
    <?php while($student = $students->fetch_assoc()): ?>
        <li><?= $student['student_id'] ?> - <?= htmlspecialchars($student['last_name']) ?>, <?= htmlspecialchars($student['first_name']) ?></li>
    <?php endwhile; ?>
</ul>
<?php endif; ?>

<?php if($offerings && $offerings->num_rows > 0): ?>
<h3>Available Offerings</h3>
<ul>
    <?php while($offering = $offerings->fetch_assoc()): ?>
        <li><?= $offering['offering_id'] ?> - <?= htmlspecialchars($offering['course_name'] ?? 'Unknown course') ?> (<?= htmlspecialchars($offering['semester']) ?> <?= htmlspecialchars((string)$offering['year']) ?>)</li>
    <?php endwhile; ?>
</ul>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>