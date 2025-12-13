<?php
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT sp.*, p.photo_path, u.name AS sender_name
        FROM shared_photos sp
        JOIN photos p ON sp.photo_id = p.photo_id
        JOIN user_master u ON sp.sender_id = u.id
        WHERE sp.receiver_id = '$user_id'
        ORDER BY sp.shared_id DESC";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shared With Me</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.photo-box {
    width: 220px;
    margin: 10px;
    text-align: center;
}
.photo-box img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 6px;
}
</style>
</head>

<body class="p-4">

<h2 class="mb-4">Photos Shared With Me</h2>

<div class="d-flex flex-wrap">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '
        <div class="photo-box">
            <img src="'.$root.$row['photo_path'].'" alt="photo">
            <p><strong>From:</strong> '.$row['sender_name'].'</p>
        </div>';
    }
} else {
    echo "<p>No photos shared with you yet.</p>";
}
?>

</div>

</body>
</html>
