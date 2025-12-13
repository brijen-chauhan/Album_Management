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

$album_name = intval($_GET['album_name']);

$album = mysqli_query($con, "SELECT * FROM albums WHERE album_name='$album_name'");
if (mysqli_num_rows($album) == 0) {
  die("Album not found.");
}
$album_data = mysqli_fetch_assoc($album);


if (isset($_POST['upload_photos'])) {
    $album_dir = "uploads/$album_name";
    if (!is_dir($album_dir)) {
        mkdir($album_dir, 0777, true);
    }

    foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
        $file_name = $_FILES['photos']['name'][$key];
        $target_path = "$album_dir/" . basename($file_name);

        if (move_uploaded_file($tmp_name, $target_path)) {
            $path = mysqli_real_escape_string($con, $target_path);
            mysqli_query($con, "INSERT INTO photos (album_name, photo_path) VALUES ('$album_name', '$path')");
        }
    }

    echo "<script>alert('Photos uploaded successfully!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Photos to Album</title>
    <link rel="stylesheet" href="creat.css">
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 40px; }
        form { background: white; padding: 20px; max-width: 400px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        input[type="file"] { width: 100%; padding: 8px; margin: 10px 0; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .gallery { margin-top: 30px; display: flex; flex-wrap: wrap; gap: 10px; }
        .gallery img { width: 150px; height: 150px; object-fit: cover; border-radius: 5px; border: 1px solid #ccc; }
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
<h2>Add Photos to Album: <u><?php echo htmlspecialchars($album_data['album_name']); ?></u></h2>

<form method="POST" enctype="multipart/form-data">
    <label>Select Photos:</label>
    <input type="file" name="photos[]" multiple required>
    <button type="submit" name="upload_photos">Upload</button>
    <button type="submit" name="delete_photos">Delete</button>
</form>


<div class="gallery">
<?php
$photos = mysqli_query($con, "SELECT * FROM photos WHERE album_id='$album_id'");
while ($row = mysqli_fetch_assoc($photos)) {
    echo "<img src='{$row['photo_path']}' alt='photo'>";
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
