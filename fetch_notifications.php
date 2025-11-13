<?php
// Connect to the database
include("connection.php");
date_default_timezone_set('Africa/Kigali');

// Fetch unseen notifications (limit to the most recent 6)
$query = "SELECT * FROM notifications WHERE status = 'unseen' ORDER BY created_at DESC LIMIT 6";
$result = $conn->query($query);

// Calculation of time ago
function timeAgo($datetime, $full = false) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = [
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    ];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

// Fetch total unseen notification count
$unseen_count_query = "SELECT COUNT(*) as count FROM notifications WHERE status = 'unseen'";
$unseen_count_result = $conn->query($unseen_count_query);
$unseen_count = $unseen_count_result->fetch_assoc()['count'];

$notifications = [];
while ($row = $result->fetch_assoc()) {
    // Add the 'time_ago' key to each notification
    $row['time_ago'] = timeAgo($row['created_at']);
    $notifications[] = $row;
}

// Close the connection
$conn->close();

// Return notifications as JSON
echo json_encode([
    "notifications" => $notifications,
    "unseen_count" => $unseen_count
]);
?>
