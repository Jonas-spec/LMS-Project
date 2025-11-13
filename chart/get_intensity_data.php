<?php

include("../connection.php");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT timestamp, intensity FROM street_light_logs ORDER BY timestamp ASC";
$result = $conn->query($sql);

$timestamps = [];
$intensities = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $timestamps[] = $row['timestamp'];
        $intensities[] = $row['intensity'];
    }
}

echo json_encode([
    'timestamps' => $timestamps,
    'intensities' => $intensities
]);

$conn->close();
?>
