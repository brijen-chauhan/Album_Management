<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM albums WHERE user_id = '$user_id'";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Albums</title>

<style>
.gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
}
.album-box {
    width: 200px;
    border: 1px solid #ddd;
    padding: 8px;
    background: white;
    text-align: center;
    border-radius: 6px;
    position: relative;
}
.album-box img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 4px;
}
.album-checkbox {
    position: absolute;
    top: 8px;
    left: 8px;
    transform: scale(1.3);
}
.album-name {
    margin-top: 6px;
    font-weight: bold;
    color: #333;
}
</style>

</head>
<body>

<h2>Share Albums</h2>

<form action="share_albums_action.php" method="POST">
<div class="gallery">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($album = mysqli_fetch_assoc($result)) {

        // Fetch one cover photo for the album
        $album_id = $album['album_id'];
        $cover = mysqli_query($con, "SELECT photo_path FROM photos WHERE album_id='$album_id' LIMIT 1");
        $cover_photo = mysqli_fetch_assoc($cover);
        
        $cover_img = $cover_photo
            ? "../" . $cover_photo['photo_path']
            : "../default_album.jpg"; // Fallback image
        
        echo "
        <div class='album-box'>
            <input type='checkbox' class='album-checkbox' name='album_ids[]' value='{$album_id}'>
            <img src='{$cover_img}' alt='Album'>
            <div class='album-name'>{$album['album_name']}</div>
        </div>
        ";
    }
} else {
    echo "<p>No albums found.</p>";
}
?>

</div>

<br>
<label>Share with:</label>
<select name="shared_to" required>
    <option value="" disabled selected>Select user</option>
    <?php
    $userQuery = mysqli_query($con, "SELECT id, name FROM user_master WHERE id != '$user_id'");
    while ($u = mysqli_fetch_assoc($userQuery)) {
        echo "<option value='{$u['id']}'>{$u['name']}</option>";
    }
    ?>
</select>


<br><br>
<button type="submit">Share Album</button>
</form>

</body>
</html>
