<?php
include("connection.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the light ID
$unique_id = $_GET['unique_id'];

// Fetch the settings for the street light
$sql = "SELECT start_time, end_time FROM control WHERE unique_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $unique_id);
$stmt->execute();
$result = $stmt->get_result();
$streetLight = $result->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($streetLight);

$stmt->close();
$conn->close();

?>
