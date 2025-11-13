<?php
// Start session or include your database connection here
session_start();
// include 'db_connection.php'; // Uncomment and set up your DB connection

// Get the JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Check if data is received
if (isset($data['unique_id']) && isset($data['status'])) {
    $unique_id = intval($data['unique_id']);
    $newStatus = $data['status'] === 'on' ? 'on' : 'off'; // Ensure status is either 'on' or 'off'

    // Update the street light status in the database
    // Replace with your actual update query
    $query = "UPDATE control SET switch = '$newStatus' WHERE unique_id = '$unique_id";
    $result = mysqli_query($connection, $query);

    // For demonstration, we'll assume the update is successful
    $updateSuccess = true; // Change this based on your query execution result

    if ($updateSuccess) {
        // Return a success response
        echo json_encode(['success' => true]);
    } else {
        // Return a failure response
        echo json_encode(['success' => false]);
    }
} else {
    // Return an error response for missing data
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
}
?>
