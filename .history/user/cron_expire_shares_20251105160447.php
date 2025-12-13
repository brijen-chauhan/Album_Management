<?php

include "../INCLUDE/connection.php";

// Get current date and time
$current_time = date('Y-m-d H:i:s');

// Update expired album shares
$album_query = "UPDATE album_shares 
                SET status = 'expired' 
                WHERE expires_at < '$current_time' AND status = 'active'";

if ($conn->query($album_query) === TRUE) {
    $album_count = $conn->affected_rows;
    $log_message = "Album shares expired: $album_count | ";
} else {
    $log_message = "Error updating album shares: " . $conn->error . " | ";
}

// Update expired photo shares
$photo_query = "UPDATE photo_shares 
                SET status = 'expired' 
                WHERE expires_at < '$current_time' AND status = 'active'";

if ($conn->query($photo_query) === TRUE) {
    $photo_count = $conn->affected_rows;
    $log_message .= "Photo shares expired: $photo_count";
} else {
    $log_message .= "Error updating photo shares: " . $conn->error;
}

// Log the execution
$log_file = __DIR__ . '/cron_log.txt';
$timestamp = date('Y-m-d H:i:s');
file_put_contents($log_file, "[$timestamp] " . $log_message . "\n", FILE_APPEND);

echo $log_message;

$conn->close();
?>