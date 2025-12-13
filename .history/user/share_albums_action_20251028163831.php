<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_POST['album_ids'])) {
    die("No album selected");
}

$shared_by = $_SESSION['user_id'];
$shared_to = $_POST['shared_to'];
$album_ids = $_POST['album_ids'];

foreach ($album_ids as $album_id) {
    mysqli_query($con, "INSERT INTO shared_albums (album_id, shared_by, shared_to)
                        VALUES ('$album_id', '$shared_by', '$shared_to')");
}

echo "<script>alert('Album shared successfully'); window.location.href='view_albums.php';</script>";
?>
