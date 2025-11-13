<?php 
include('connection.php');
$sql = "SELECT id, pole_number, unique_id, status, intensity, model, latitude, longitude FROM street_lights";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(array('data' => $data));
} else {
    echo json_encode(array('error' => 'No records found.'));
}

?>