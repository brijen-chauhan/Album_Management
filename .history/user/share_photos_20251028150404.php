<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

if (!isset($_POST['selected_photos']) || !isset($_POST['share_to'])) {
    die("No photos or users selected");
}

$album_id = $_POST['album_id'];
$selected_photos = $_POST['selected_photos'];
$share_users = $_POST['share_to'];
$user_id = $_SESSION['user_id']; // current user ID

foreach ($selected_photos as $photo_id) {
    foreach ($share_users as $user) {

        // prevent duplicate entries
        $check = mysqli_query($con, 
        "SELECT * FROM shared_photos 
        WHERE photo_id='$photo_id' AND shared_by='$user_id' AND shared_to='$user'");

        if (mysqli_num_rows($check) == 0) {

            mysqli_query($con,
            "INSERT INTO shared_photos (photo_id, shared_by, shared_to, shared_at)
             VALUES ('$photo_id', '$user_id', '$user', NOW())");
        }
    }
}

echo "<script>
alert('Photos shared successfully');
window.location.href='view_albums.php';
</script>";
?>
