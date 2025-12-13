<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];

$selected_albums = $_POST['selected_albums'] ?? [];
$shared_to_user_id = $_POST['shared_to_user_id'] ?? '';

if (empty($selected_albums) || empty($shared_to_user_id)) {
    echo "<script>alert('Select at least 1 album and a user to share with'); window.history.back();</script>";
    exit;
}

foreach ($selected_albums as $aid) {
    
    $sql = "INSERT INTO shared_albums (album_id, shared_with, shared_by, shared_at)
            VALUES ('$aid', '$shared_to_user_id', '$user_id', NOW())";
    mysqli_query($con, $sql);
        
}

echo "<script>alert('Albums Shared Successfully'); 
window.location='view.php';</script>";
?>