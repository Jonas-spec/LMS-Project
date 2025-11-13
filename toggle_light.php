<?php
include("connection.php");
$unique_id = $_POST['unique_id'];  // Specify the streetlight's unique ID
$serverUrl = 'http://192.168.1.92/toggle';
// echo "hello world";

if(!isset($_POST['toggling'])){

    
// Get POST data from the AJAX request
$switch = $_POST['switch'] ?? 'OFF';
$start_time = $_POST['start_time'] ?? '18:00';
$end_time = $_POST['end_time'] ?? '06:00';
$intensity = $_POST['intensity'] ?? 50;

$query = "UPDATE control SET switch = ?, start_time = ?, end_time = ?, new_intensity = ? WHERE unique_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sssds", $switch, $start_time, $end_time, $intensity, $unique_id);
$stmt->execute();
$stmt->close();
$conn->close();

}


// Use cURL to send the toggle request
if(isset($_POST['toggling'])){

    $switch = $_POST['switch'] ?? 'OFF';
    $intensity = $_POST['intensity'] ?? 50;
    $ch = curl_init($serverUrl);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['unique_id' => $unique_id, 'switch' => $switch, 'intensity' => $intensity]));
$response = curl_exec($ch);

if ($response === false) {
    echo "Error: " . curl_error($ch);
} else {
    echo $response;
}
curl_close($ch);
}


?>
