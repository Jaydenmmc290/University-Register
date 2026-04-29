<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$error = "";
$department_name = "";

if($_POST){
    $department_name = trim($_POST['department_name']);

    if($department_name === ""){
        $error = "Department name is required.";
    } else {
        $safe_name = $dbc->real_escape_string($department_name);
        $dbc->query("INSERT INTO Department (department_name) VALUES ('$safe_name')");
        header("Location: list.php");
        exit;
    }
}
?>

<h2>Add Department</h2>
<form method="POST">
<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
Department Name: <input name="department_name" value="<?= htmlspecialchars($department_name) ?>"><br><br>
<button>Add</button>
</form>

<?php include("../includes/footer.php"); ?>