<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = $_GET['id'];
$result = $dbc->query("SELECT * FROM Instructor WHERE instructor_id=$id");
$row = $result->fetch_assoc();
$error = "";

if($_POST){
	$first_name = trim($_POST['first_name']);
	$last_name = trim($_POST['last_name']);
	$email = trim($_POST['email']);
	$department_id = trim($_POST['department_id']);

	if($department_id === "" || !ctype_digit($department_id)){
		$error = "Department ID must be a valid number.";
	} else {
		$department_check = $dbc->query("SELECT department_id FROM Department WHERE department_id=" . (int)$department_id);

		if(!$department_check || $department_check->num_rows === 0){
			$error = "Department ID not found. Use one of the valid department IDs listed below.";
		} else {
			try {
				$dbc->query("UPDATE Instructor SET
first_name='$first_name', last_name='$last_name', email='$email', department_id='" . (int)$department_id . "'
WHERE instructor_id=$id");

				header("Location: list.php");
				exit;
			} catch (mysqli_sql_exception $e) {
				$error = "Could not update instructor. Check that Department ID exists. Database message: " . $e->getMessage();
			}
		}
	}

	$row['first_name'] = $first_name;
	$row['last_name'] = $last_name;
	$row['email'] = $email;
	$row['department_id'] = $department_id;
}

$departments = $dbc->query("SELECT department_id, department_name FROM Department ORDER BY department_id");
?>

<form method="POST">
<?php if($error): ?>
<p style="color: red;"><?= $error ?></p>
<?php endif; ?>
First Name:<input name="first_name" value="<?= $row['first_name'] ?>"><br>
Last Name:<input name="last_name" value="<?= $row['last_name'] ?>"><br>
Email:<input name="email" value="<?= $row['email'] ?>"><br>
Department ID:<input name="department_id" type="number" value="<?= $row['department_id'] ?>"><br><br>
<button>Update</button>
</form>

<?php if($departments && $departments->num_rows > 0): ?>
<h3>Available Departments</h3>
<ul>
	<?php while($department = $departments->fetch_assoc()): ?>
		<li><?= $department['department_id'] ?> - <?= htmlspecialchars($department['department_name']) ?></li>
	<?php endwhile; ?>
</ul>
<?php endif; ?>