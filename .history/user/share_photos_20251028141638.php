<?php
include("../INCLUDE/connection.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized!");
}

$shared_by = $_SESSION['user_id'];
$album_id = $_POST['album_id'] ?? '';
$selected_photos = $_POST['selected_photos'] ?? [];
$share_to = $_POST['share_to'] ?? [];

if (empty($selected_photos) || empty($share_to)) {
    die("No photos or users selected.");
}

foreach ($share_to as $user_id) {
    foreach ($selected_photos as $photo_id) {
        $sql = "INSERT INTO shared_photos (photo_id, shared_by, shared_to)
                VALUES ('$photo_id', '$shared_by', '$user_id')";
        mysqli_query($con, $sql);
    }
}

echo "<script>
alert('Photos shared successfully!');
window.location.href = 'your_albums.php';
</script>";
?>
