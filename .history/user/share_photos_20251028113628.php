<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_POST['selected_photos']) || empty($_POST['selected_photos'])) {
    echo "<p>No photos selected.</p>";
    echo '<a href="javascript:history.back()">Go Back</a>';
    exit;
}

$selectedPhotos = $_POST['selected_photos'];
$photoIds = implode(",", array_map('intval', $selectedPhotos));

$sql = "SELECT photo_path FROM photos WHERE photo_id IN ($photoIds)";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Shared Photos</title>
<style>
    .photo-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    .photo-box img {
        width: 250px;
        height: 160px;
        object-fit: cover;
        border: 3px solid #4caf50;
        border-radius: 6px;
    }
    a.back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #4caf50;
        color: white;
        text-decoration: none;
        border-radius: 6px;
    }
</style>
</head>
<body>

<h2>Photos Shared Successfully</h2>

<div class="photo-container">
<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo '
        <div class="photo-box">
            <img src="../'. $row['photo_path'] .'">
        </div>
    ';
}
?>
</div>

<a href="javascript:history.back()" class="back-btn">Back</a>

</body>
</html>
