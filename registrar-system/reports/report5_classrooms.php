<?php
require_once(__DIR__ . "/../config/mysqli_connect.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Classroom Usage Report</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="report-container">
    <div class="back-link">
        <a href="../index.php">← Back to Dashboard</a>
    </div>
    <h2>Classroom Usage</h2>

<?php
$sql = "
SELECT cl.classroom_id, cl.building, cl.room_number, cl.capacity, COUNT(co.offering_id) AS total_classes
FROM Classroom cl
LEFT JOIN Course_Offering co ON cl.classroom_id = co.classroom_id
GROUP BY cl.classroom_id, cl.building, cl.room_number, cl.capacity
ORDER BY total_classes DESC
";

$result = $dbc->query($sql);

if (!$result) {
    die("Query failed: " . $dbc->error);
}

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>Classroom ID</th>
                        <th>Building</th>
                        <th>Room Number</th>
                        <th>Capacity</th>
            <th>Total Classes</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['classroom_id']}</td>
                                <td>" . htmlspecialchars($row['building']) . "</td>
                                <td>" . htmlspecialchars($row['room_number']) . "</td>
                                <td>{$row['capacity']}</td>
                <td>{$row['total_classes']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No records found.";
}
?>
</div>

</body>
</html>