<?php
session_start();
include("../INCLUDE/backbutton.php");

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "Album_Management";
$con = mysqli_connect($servername, $dbuser, $dbpass, $dbname);

if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}

if (!isset($_GET['album_id'])) {
    die("Invalid request.");
}

$album_id = intval($_GET['album_id']);

$album = mysqli_query($con, "SELECT * FROM albums WHERE album_id='$album_id'");
if (mysqli_num_rows($album) == 0) {
    die("Album not found.");
}
$album_data = mysqli_fetch_assoc($album);

// Handle deleting a single photo
if (isset($_GET['delete_photo'])) {
    $photo_id = intval($_GET['delete_photo']);
    $photo_query = mysqli_query($con, "SELECT * FROM photos WHERE photo_id='$photo_id' LIMIT 1");
    if ($row = mysqli_fetch_assoc($photo_query)) {
        if (file_exists($row['photo_path'])) {
            unlink($row['photo_path']);
        }
        mysqli_query($con, "DELETE FROM photos WHERE photo_id='$photo_id'");
    }
    header("Location: add_photos.php?album_id=$album_id");
    exit();
}

// Handle upload
if (isset($_POST['upload_photos'])) {
    $album_dir = "uploads/$album_id";
    if (!is_dir($album_dir)) {
        mkdir($album_dir, 0777, true);
    }

    foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
        $file_name = basename($_FILES['photos']['name'][$key]);
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

        // Unique filename
        $new_filename = uniqid("img_") . "." . $file_ext;
        $target_path = "$album_dir/" . $new_filename;

        if (move_uploaded_file($tmp_name, $target_path)) {
            mysqli_query($con, "INSERT INTO photos (album_id, photo_path) VALUES ('$album_id', '$target_path')");
        }
    }

    echo "<script>alert('Photos uploaded successfully!'); window.location.href='add_photos.php?album_id=$album_id';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Photos</title>
    <link rel="stylesheet" href="creat.css">
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 40px; }
        form { background: white; padding: 20px; max-width: 400px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        input[type="file"] { width: 100%; padding: 8px; margin: 10px 0; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .gallery { margin-top: 30px; display: flex; flex-wrap: wrap; gap: 15px; }
        .photo-box { position: relative; width: 150px; height: 150px; }
        .photo-box img { width: 100%; height: 100%; object-fit: cover; border-radius: 5px; border: 1px solid #ccc; }
        .delete-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: red;
            color: white;
            font-size: 11px;
            padding: 3px 6px;
            border-radius: 3px;
            text-decoration: none;
        }
        .delete-btn:hover { background: darkred; }
    </style>
</head>
<body>

<nav>
    <ul>
        <li><a href="#">How_To_Use</a></li>
        <li><a href="#">Contact_Us</a></li>
        <li>
            <div class="logo">
                <img src="profile.png" id="profile-trigger">
                <div id="dropdown-menu" class="dropdown-menu">
                    <a href="ajax/update.php" class="dropdown-item">Update</a>
                    <a href="user_login.php" class="dropdown-item log-out">Log Out</a>
                </div>
            </div>
        </li>
    </ul>
</nav>

<h2>Manage Photos in Album: <u><?php echo htmlspecialchars($album_data['album_name']); ?></u></h2>

<form method="POST" enctype="multipart/form-data">
    <label>Select Photos:</label>
    <input type="file" name="photos[]" multiple required>
    <button type="submit" name="upload_photos">Upload</button>
</form>

<div class="gallery">
<?php
$photos = mysqli_query($con, "SELECT * FROM photos WHERE album_id='$album_id'");
if (mysqli_num_rows($photos) == 0) {
    echo "No photos found.";
}
while ($row = mysqli_fetch_assoc($photos)) {
    echo "
    <div class='photo-box'>
        <img src='{$row['photo_path']}' alt='photo'>
        <a class='delete-btn' href='add_photos.php?album_id=$album_id&delete_photo={$row['photo_id']}'
           onclick=\"return confirm('Delete this photo?');\">X</a>
    </div>";
}
?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const trigger = document.getElementById('profile-trigger');
        const menu = document.getElementById('dropdown-menu');

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            menu.classList.toggle('show');
        });

        document.addEventListener('click', (event) => {
            if (!menu.contains(event.target) && !trigger.contains(event.target)) {
                menu.classList.remove('show');
            }
        });
    });
</script>

</body>
</html>
