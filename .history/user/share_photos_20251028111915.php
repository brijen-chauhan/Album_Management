<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_POST['selected_photos']) || empty($_POST['selected_photos'])) {
    echo "<p>No photos selected for sharing.</p>";
    echo '<a href="javascript:history.back()">Go Back</a>';
    exit;
}

$selectedPhotos = $_POST['selected_photos'];

$photoIds = implode(",", array_map('intval', $selectedPhotos));
$sql = "SELECT photo_path FROM photos WHERE photo_id IN ($photoIds)";
$result = mysqli_query($con, $sql);


echo "<h2>Selected Photos Shared Successfully</h2>";

echo '<div style="display:flex; flex-wrap:wrap; gap:15px;">';

while ($row = mysqli_fetch_assoc($result)) {
    echo '
        <div>
            <img src="../'. $row['photo_path'] .'" style="width:200px; height:120px; object-fit:cover; border:2px solid #4caf50;">
        </div>
    ';
}

echo "</div>";

echo '<br><a href="javascript:history.back()" style="padding:10px 20px; background:#4caf50; color:#fff; text-decoration:none; border-radius:5px;">Back</a>';

?>
