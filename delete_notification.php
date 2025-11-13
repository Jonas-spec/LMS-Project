<?php
include("connection.php");

header('Content-Type: application/json');

// Prepare a default response
$response = ['success' => false];

if (isset($_POST['id'])) {
    $id = intval($_POST['id']); // Sanitize the input

    // SQL query to delete the notification
    $query = "DELETE FROM notifications WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $response['success'] = true;  // Set success to true if deletion is successful
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();

// Send the response back as JSON
echo json_encode($response);
