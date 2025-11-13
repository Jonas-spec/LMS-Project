<?php

include("../connection.php");

include("../threshold.php");

$sql = "SELECT status, COUNT(*) AS count FROM street_lights GROUP BY status";
$result = $conn->query($sql);

$stats = ['working' => 0, 'low_intensity' => 0, 'off' => 0];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $stats[$row['status']] = $row['count'];
    }
}

// if($stats["low_intensity"] > $low_intensity_threshold && $stats["off"] == 0 ){


// }


// echo $stats;
echo json_encode($stats);

$conn->close();
?>
