<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_POST['album_ids']) || empty($_POST['album_ids'])) {
    die("Please select at least one album.");
}

$shared_by = $_SESSION['user_id'];
$share_user_id = $_POST['share_user_id'];

foreach ($_POST['album_ids'] as $album_id) {
    $sql = "INSERT INTO shared_albums (album_id, user_id, shared_by) 
            VALUES ('$album_id', '$share_user_id', '$shared_by')";
    mysqli_query($con, $sql);
}

header("Location: shared_albums.php?success=1");
exit;
?>
