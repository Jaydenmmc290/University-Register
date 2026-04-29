<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $dbc->query("SELECT department_id, department_name FROM Department WHERE department_id=$id");
$row = $result ? $result->fetch_assoc() : null;
$error = "";

if(!$row){
    echo "<p>Department not found.</p>";
    include("../includes/footer.php");
    exit;
}

if($_POST){
    $department_name = trim($_POST['department_name']);

    if($department_name === ""){
        $error = "Department name is required.";
    } else {
        $safe_name = $dbc->real_escape_string($department_name);
        $dbc->query("UPDATE Department SET department_name='$safe_name' WHERE department_id=$id");
        header("Location: list.php");
        exit;
    }

    $row['department_name'] = $department_name;
}
?>

<h2>Edit Department</h2>
<form method="POST">
<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
Department Name: <input name="department_name" value="<?= htmlspecialchars($row['department_name']) ?>"><br><br>
<button>Update</button>
</form>

<?php include("../includes/footer.php"); ?>