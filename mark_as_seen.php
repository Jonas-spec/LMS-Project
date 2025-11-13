<?php
include("connection.php");
$notification_id = $_POST['notification_id'];

// Mark the notification as seen
$query = "UPDATE notifications SET status = 'seen', seen_at = NOW() WHERE id = $notification_id";
$conn->query($query);

// Update the unseen notification count
$unseen_count_query = "SELECT COUNT(*) as count FROM notifications WHERE status = 'unseen'";
$unseen_count_result = $conn->query($unseen_count_query);
$unseen_count = $unseen_count_result->fetch_assoc()['count'];

echo json_encode(["unseen_count" => $unseen_count]);
?>
