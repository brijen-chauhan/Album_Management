<?php

include("../INCLUDE/connection.php");

// Check login
if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check if photos are selected
    if (!isset($_POST['selected_photos']) || count($_POST['selected_photos']) === 0) {
        die("No photos selected.");
    }

    // Check target user to share with
    if (!isset($_POST['share_to']) || empty($_POST['share_to'])) {
        die("Select a user to share with.");
    }

    $share_to = intval($_POST['share_to']);
    $selected_photos = $_POST['selected_photos'];

    foreach ($selected_photos as $photo_id) {
        $photo_id = intval($photo_id);

        $sql = "INSERT INTO shared_photos (photo_id, shared_by, shared_to) 
                VALUES ('$photo_id', '$user_id', '$share_to')";
        mysqli_query($con, $sql);
    }

    echo "<script>alert('Photos shared successfully.'); window.location.href='load_photo.php?album_id=".$_POST['album_id']."';</script>";
} else {
    echo "Invalid request.";
}
?>
