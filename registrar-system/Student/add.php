<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
if($_POST){
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$major = $_POST['major'];

$dbc->query("INSERT INTO Student(first_name,last_name,email,major)
VALUES('$first_name','$last_name','$email','$major')");

header("Location: list.php");
}
?>

<form method="POST">
First Name:<input name="first_name"><br>
Last Name:<input name="last_name"><br>
Email:<input name="email"><br>
Major:<input name="major"><br>
<button>Add</button>
</form>