<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$my_id = $_SESSION['user_id'];

$sql = "SELECT sp.*, p.photo_path, u.name AS sender_name, u.email AS sender_email
        FROM shared_photos sp
        JOIN photos p ON sp.photo_id = p.photo_id
        JOIN user_master u ON sp.shared_by = u.user_id
        WHERE sp.shared_to = '$my_id'
        ORDER BY sp.shared_at DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shared With Me</title>

<style>
body {
    background: #f0f0f0;
    font-family: Arial, sans-serif;
}
h2 {
    text-align: center;
    margin-top: 30px;
    color: #5cb85c;
}
.container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    padding: 30px;
    gap: 20px;
}
.photo-box {
    background: #fff;
    width: 260px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    text-align: center;
    padding-bottom: 10px;
}
.photo-box img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}
.info {
    margin-top: 10px;
    font-size: 14px;
}
.info b {
    color: #333;
}
</style>

</head>
<body>

<h2>Shared With Me</h2>

<div class="container">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '
        <div class="photo-box">
            <img src="'.$root.$row['photo_path'].'" alt="Photo">
            <div class="info">
                <p><b>'.$row['sender_name'].'</b></p>
                <p>'.$row['sender_email'].'</p>
                <p style="font-size:12px;color:gray;">
                    Shared on: '.date("d M Y", strtotime($row['shared_at'])).'
                </p>
            </div>
        </div>';
    }
} else {
    echo "<p style='text-align:center;'>No photos shared with you yet.</p>";
}
?>
</div>

</body>
</html>
