<?php
include("../INCLUDE/connection.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT sp.id AS shared_id, sp.shared_at, 
       p.photo_path, p.caption,
       u.name AS sender_name, u.email AS sender_email
FROM shared_photos sp
INNER JOIN photos p ON sp.photo_id = p.photo_id
INNER JOIN user_master u ON sp.shared_by = u.id
WHERE sp.shared_to = '$user_id'
ORDER BY sp.shared_at DESC
";

$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shared Photos</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .photo-card {
            border: 1px solid #ccc;
            padding: 10px;
            width: 260px;
            display: inline-block;
            margin: 10px;
            text-align: center;
        }
        .photo-card img {
            width: 230px;
            height: 180px;
            object-fit: cover;
        }
        .sender-info {
            font-size: 14px;
            margin-top: 6px;
            color: #333;
        }
        .date-info {
            font-size: 12px;
            color: gray;
        }
    </style>
</head>

<body>
<h2>Shared Photos</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "
        <div class='photo-card'>
            <img src='../uploads/{$row['photo_path']}' alt='photo'>
            <p>{$row['caption']}</p>
            <div class='sender-info'>
                Shared by: <strong>{$row['sender_name']}</strong><br>
                ({$row['sender_email']})
            </div>
            <p class='date-info'>Shared on: {$row['shared_at']}</p>
        </div>";
    }
} else {
    echo "<p>No shared photos found.</p>";
}
?>

</body>
</html>
