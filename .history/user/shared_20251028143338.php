<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT sp.*, p.photo_path, p.album_id, um.username AS sender_name
        FROM shared_photos sp
        JOIN photos p ON sp.photo_id = p.id
        JOIN user_master um ON sp.shared_by = um.id
        WHERE sp.shared_to = '$user_id'
        ORDER BY sp.shared_at DESC";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shared Photos</title>
<style>
.gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}
.photo-box {
    width: 200px;
    border: 1px solid #ddd;
    padding: 8px;
    background: white;
    text-align: center;
}
.photo-box img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}
.sender-info {
    font-size: 14px;
    color: #444;
    margin-top: 5px;
}
</style>
</head>
<body>

<h2>Shared With You</h2>

<div class="gallery">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='photo-box'>";
        echo "<img src='../uploads/".$row['photo_path']."' alt='Photo'>";
        echo "<div class='sender-info'>Shared by: ".$row['sender_name']."</div>";
        echo "</div>";
    }
} else {
    echo "<p>No shared photos yet.</p>";
}
?>

</div>

</body>
</html>
