<?php
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $sender_id = $_SESSION['user_id'];
    $album_id = $_POST['album_id'] ?? '';
    $selected_photos = $_POST['selected_photos'] ?? [];
    $share_to_users = $_POST['share_to'] ?? [];

    if (empty($selected_photos) || empty($share_to_users)) {
        die("No photo or user selected.");
    }

    foreach ($selected_photos as $photo_id) {
        foreach ($share_to_users as $receiver_id) {
            $sql = "INSERT INTO shared_photos (sender_id, receiver_id, album_id, photo_id, created_at)
                    VALUES ('$sender_id', '$receiver_id', '$album_id', '$photo_id', NOW())";

            mysqli_query($con, $sql);
        }
    }

    echo "<script>
            alert('Photos shared successfully.');
            window.location.href='../USER/shared.php';
          </script>";
    exit;
}
?>
