<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 1: Update expired shares
$conn->query("UPDATE album_shares SET status = 'expired' WHERE expires_at < NOW() AND status = 'active'");

// Step 2: Optionally delete expired shares
// Uncomment the below line if you want to delete them completely
// $conn->query("DELETE FROM album_shares WHERE expires_at < NOW()");

echo "Expired album shares updated successfully at " . date('Y-m-d H:i:s');

$conn->close();
?>
