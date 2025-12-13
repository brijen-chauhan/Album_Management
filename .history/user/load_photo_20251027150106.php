<?php
$con = mysqli_connect("localhost", "root", "", "Album_Management");

$album_id = $_GET['album_id'];
$photos = mysqli_query($con, "SELECT * FROM photos WHERE album_id='$album_id'");

if (mysqli_num_rows($photos) > 0) {
    while ($p = mysqli_fetch_assoc($photos)) {
        echo "<img src='".$p['photo_path']."' class='photo'>";
    }
} else {
    echo "<p>No photos uploaded yet</p>";
}
?>
