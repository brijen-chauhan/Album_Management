<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];

$selected_albums = $_POST['selected_albums'] ?? [];
$selected_users = $_POST['share_to'] ?? []; 

if (empty($selected_albums) || empty($selected_users)) {
    echo "<script>alert('Select at least 1 album and 1 user'); window.history.back();</script>";
    exit;
}

foreach ($selected_albums as $aid) {
    foreach ($selected_users as $uid) {
        $sql = "INSERT INTO shared_albums (album_id, shared_with, shared_by, shared_at)
                VALUES ('$aid', '$uid', '$user_id', NOW())";
        mysqli_query($con, $sql);
    }
}

echo "<script>alert('Albums Shared Successfully'); 
window.location='view.php';</script>";
?>