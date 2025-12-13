<?php
include("../INCLUDE/connection.php");

if (!isset($_POST['photo_ids']) || !isset($_POST['selected_users'])) {
    die("No selection made");
}

$photo_ids = $_POST['photo_ids'];
$users = json_decode($_POST['selected_users']);
$sender_id = $_SESSION['user_id'];

foreach ($photo_ids as $photo) {
    foreach ($users as $user) {
        mysqli_query($con, 
            "INSERT INTO shared_photos (photo_id, sender_id, receiver_id) 
             VALUES ('$photo', '$sender_id', '$user')");
    }
}

echo "<script>alert('Photos shared successfully'); window.location='share.php';</script>";
?>
