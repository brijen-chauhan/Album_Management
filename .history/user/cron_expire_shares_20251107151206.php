<?php
include "../INCLUDE/connection.php";

// Get current date and time
$current_time = date('Y-m-d H:i:s');

// Update expired album shares - Set status to 'expired'
$album_query = "UPDATE album_shares 
                SET status = 'expired' 
                WHERE expires_at < ? 
                AND expires_at != '0000-00-00 00:00:00'
                AND status = 'active'";

$album_stmt = $con->prepare($album_query);
if (!$album_stmt) {
    die("Prepare failed: " . $con->error);
}

$album_stmt->bind_param("s", $current_time);
$album_stmt->execute();
$album_count = $album_stmt->affected_rows;
$album_stmt->close();

// Update expired photo shares - Set status to 'expired'
$photo_query = "UPDATE photo_shares 
                SET status = 'expired' 
                WHERE expires_at < ? 
                AND expires_at != '0000-00-00 00:00:00'
                AND status = 'active'";

$photo_stmt = $con->prepare($photo_query);
if (!$photo_stmt) {
    die("Prepare failed: " . $con->error);
}

$photo_stmt->bind_param("s", $current_time);
$photo_stmt->execute();
$photo_count = $photo_stmt->affected_rows;
$photo_stmt->close();

// Log the execution
$log_file = __DIR__ . '/cron_log.txt';
$timestamp = date('Y-m-d H:i:s');
$log_message = "[$timestamp] Album shares expired: $album_count | Photo shares expired: $photo_count\n";
file_put_contents($log_file, $log_message, FILE_APPEND);

echo $log_message;

$con->close();
?>