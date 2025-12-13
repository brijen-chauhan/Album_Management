<?php
include("../INCLUDE/connection.php");


$album_id = $_GET['album_id'];

$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);
echo'<div class="photo_container">';
if (mysqli_num_rows($result) > 0) {

    while ($photo = mysqli_fetch_assoc($result)) {
        echo '<img src="'.$root.$photo['photo_path'].'" class="photo">';
    }

} else {
    echo "<p>No photos uploaded in this album.</p>";
}
echo '</div>';

?>
<body>
    <style>
        .photo {
    width: 250px;
    height: 160px;
    border-radius: 10px;
    object-fit: cover;
    margin: 15px;
}
.photo-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

    </style>
</body>
