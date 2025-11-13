<?php
include("connection.php");

$sql = "SELECT id, pole_number, unique_id, status, intensity, model, latitude, longitude FROM street_lights";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(array('error' => 'Database query failed: ' . $conn->error));
    exit;
}


$data = array();

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(array('data' => $data));
?>
