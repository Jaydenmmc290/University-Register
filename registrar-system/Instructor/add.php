<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$error = "";
$first_name = "";
$last_name = "";
$email = "";
$department_id = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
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
            $sql = "INSERT INTO Instructor (first_name, last_name, email, department_id)
                    VALUES ('$first_name', '$last_name', '$email', '" . (int)$department_id . "')";

            try {
                $dbc->query($sql);
                header("Location: list.php");
                exit;
            } catch (mysqli_sql_exception $e) {
                $error = "Could not add instructor. Check that Department ID exists. Database message: " . $e->getMessage();
            }
        }
    }
}

$departments = $dbc->query("SELECT department_id, department_name FROM Department ORDER BY department_id");
?>

<form method="POST">
    <?php if($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>
    First Name: <input name="first_name" value="<?= htmlspecialchars($first_name) ?>"><br>
    Last Name: <input name="last_name" value="<?= htmlspecialchars($last_name) ?>"><br>
    Email: <input name="email" value="<?= htmlspecialchars($email) ?>"><br>
    Department ID: <input name="department_id" type="number" value="<?= htmlspecialchars($department_id) ?>"><br><br>
    <button type="submit">Add</button>
</form>

<?php if($departments && $departments->num_rows > 0): ?>
<h3>Available Departments</h3>
<ul>
    <?php while($department = $departments->fetch_assoc()): ?>
        <li><?= $department['department_id'] ?> - <?= htmlspecialchars($department['department_name']) ?></li>
    <?php endwhile; ?>
</ul>
<?php endif; ?>