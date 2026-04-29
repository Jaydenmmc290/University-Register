<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = $_GET['id'];
$dbc->query("DELETE FROM Instructor WHERE instructor_id=$id");

header("Location: list.php");
?>