<?php
include("../INCLUDE/connection.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Login required");
}

$sender = $_SESSION['user_id'];
$album_id = $_POST['album_id'];
$photos = $_POST['selected_photos'];
$users = $_POST['share_to'];

if(empty($photos) || empty($users)){
    die("Please select users and photos.");
}

foreach ($photos as $photo_id) {
    foreach ($users as $user_id) {
        $sql = "INSERT INTO shared_photos (photo_id, shared_by, shared_to, shared_at)
                VALUES ('$photo_id', '$sender', '$user_id', NOW())";
        mysqli_query($con, $sql);
    }
}

echo "<script>alert('Photos shared successfully!'); window.location='shared.php';</script>";
?>
