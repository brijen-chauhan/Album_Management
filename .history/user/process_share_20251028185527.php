<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];

// Decode selected users sent from Select2
$selected_users = json_decode($_POST['selected_users'], true);
$photo_ids = $_POST['photo_ids'] ?? [];

if (empty($selected_users) || empty($photo_ids)) {
    echo "<script>alert('Select at least 1 user and 1 photo'); window.history.back();</script>";
    exit;
}

// Insert sharing records into DB
foreach ($photo_ids as $pid) {
    foreach ($selected_users as $uid) {
        $sql = "INSERT INTO shared_photos (photo_id, shared_with, shared_by)
                VALUES ('$pid', '$uid', '$user_id')";
        mysqli_query($con, $sql);
    }
}

echo "<script>alert('Photos Shared Successfully'); 
window.location='view.php';</script>";
?>
