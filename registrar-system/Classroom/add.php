<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$error = "";
$building = "";
$room_number = "";
$capacity = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
	$building = trim($_POST['building']);
	$room_number = trim($_POST['room_number']);
	$capacity = trim($_POST['capacity']);

	if($building === ""){
		$error = "Building is required.";
	} elseif($room_number === ""){
		$error = "Room number is required.";
	} elseif($capacity === "" || !ctype_digit($capacity) || (int)$capacity <= 0){
		$error = "Capacity must be a positive whole number.";
	} else {
		$safe_building = $dbc->real_escape_string($building);
		$safe_room_number = $dbc->real_escape_string($room_number);

		$dbc->query("INSERT INTO Classroom(building, room_number, capacity)
		VALUES('$safe_building', '$safe_room_number', '" . (int)$capacity . "')");

		header("Location: list.php");
		exit;
	}
}
?>

<h2>Add Classroom</h2>

<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
Building: <input name="building" value="<?= htmlspecialchars($building) ?>"><br>
Room Number: <input name="room_number" value="<?= htmlspecialchars($room_number) ?>"><br>
Capacity: <input name="capacity" type="number" min="1" value="<?= htmlspecialchars($capacity) ?>"><br><br>
<button>Add Classroom</button>
</form>

<?php include("../includes/footer.php"); ?>