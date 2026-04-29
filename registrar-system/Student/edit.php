<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = $_GET['id'];
$result = $dbc->query("SELECT * FROM Student WHERE student_id=$id");
$row = $result->fetch_assoc();

if($_POST){
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$major = $_POST['major'];

$dbc->query("UPDATE Student SET
first_name='$first_name', last_name='$last_name', email='$email', major='$major'
WHERE student_id=$id");

header("Location: list.php");
}
?>

<form method="POST">
First Name:<input name="first_name" value="<?= $row['first_name'] ?>"><br>
Last Name:<input name="last_name" value="<?= $row['last_name'] ?>"><br>
Email:<input name="email" value="<?= $row['email'] ?>"><br>
Major:<input name="major" value="<?= $row['major'] ?>"><br>
<button>Update</button>
</form>