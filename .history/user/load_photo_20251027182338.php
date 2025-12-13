<?php
include("../INCLUDE/connection.php");


$album_id = $_GET['album_id'];

$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);
if (mysqli_num_rows($result) > 0) {

    while ($photo = mysqli_fetch_assoc($result)) {
        echo '<img src="'.$root.$photo['photo_path'].'" class="photo">';
    }

} else {
    echo "<p>No photos uploaded in this album.</p>";
}



$album_id = $_GET['album_id'];

$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);
?>

<form method="POST" action="share_photos.php">
<div class="photo-container">

<?php
if (mysqli_num_rows($result) > 0) {

    while ($photo = mysqli_fetch_assoc($result)) {
        echo '
        <div class="photo-box">
            <input type="checkbox" name="selected_photos[]" value="'.$photo['id'].'" class="photo-checkbox">
            <img src="'.$root.$photo['photo_path'].'" class="photo">
        </div>';
    }

} else {
    echo "<p>No photos uploaded in this album.</p>";
}
?>

</div>

<button type="submit" id="shareBtn" disabled>Share Selected</button>
</form>

<script>
document.addEventListener('change', function () {
    const checked = document.querySelectorAll('.photo-checkbox:checked').length;
    document.getElementById('shareBtn').disabled = checked === 0;
});
</script>
