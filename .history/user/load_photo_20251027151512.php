<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "Album_Management");

$album_id = $_GET['album_id'];

$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {

    while ($photo = mysqli_fetch_assoc($result)) {
        echo '<img src="uploads/'.$photo['photo_path'].'" class="photo">';
    }

} else {
    echo "<p>No photos uploaded in this album.</p>";
}

?>
