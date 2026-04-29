<?php include("../includes/header.php"); ?>
<?php require_once(__DIR__ . "/../config/mysqli_connect.php"); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $dbc->query("SELECT * FROM Classroom WHERE classroom_id=$id");
$row = $result ? $result->fetch_assoc() : null;
$error = "";

if(!$row){
	echo "<p>Classroom not found.</p>";
	include("../includes/footer.php");
	exit;
}

if($_POST){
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

		$dbc->query("UPDATE Classroom SET
		building='$safe_building', room_number='$safe_room_number', capacity='" . (int)$capacity . "'
		WHERE classroom_id=$id");

		header("Location: list.php");
		exit;
	}

	$row['building'] = $building;
	$row['room_number'] = $room_number;
	$row['capacity'] = $capacity;
}
?>

<h2>Edit Classroom</h2>

<?php if($error): ?>
<p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
Building: <input name="building" value="<?= htmlspecialchars($row['building']) ?>"><br>
Room Number: <input name="room_number" value="<?= htmlspecialchars($row['room_number']) ?>"><br>
Capacity: <input name="capacity" type="number" min="1" value="<?= htmlspecialchars($row['capacity']) ?>"><br><br>
<button>Update Classroom</button>
</form>

<?php include("../includes/footer.php"); ?>