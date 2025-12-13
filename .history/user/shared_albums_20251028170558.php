<?php
session_start();
include("../INCLUDE/connection.php");

$user_id = $_SESSION['user_id'];

$sql = "SELECT a.album_name, a.id 
        FROM shared_albums sa 
        JOIN albums a ON sa.album_id = a.id
        WHERE sa.user_id='$user_id'";
$result = mysqli_query($con, $sql);

echo "<h2>Albums Shared With You</h2>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p><a href='view_photos.php?album_id=".$row['id']."'>".$row['album_name']."</a></p>";
}
?>
