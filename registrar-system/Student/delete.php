<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = $_GET['id'];
$dbc->query("DELETE FROM Student WHERE student_id=$id");
header("Location: list.php");
?>