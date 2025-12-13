<?php
session_start();
include '../INCLUDE/backbutton.php';

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "Album_Management";
$con = mysqli_connect($servername, $dbuser, $dbpass, $dbname);

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

if (isset($_POST['create_album'])) {
    $user_id = $_SESSION['user_id'];
    $album_name = mysqli_real_escape_string($con, $_POST['album_name']);


    $insert_album = "INSERT INTO albums (user_id, album_name) VALUES ('$user_id', '$album_name')";
    if (mysqli_query($con, $insert_album)) {


        $safe_album_name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $album_name);

        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $album_dir = "uploads/$safe_album_name";
        if (!is_dir($album_dir)) {
            mkdir($album_dir, 0777, true);
        }

        echo "<script>alert('Album created successfully!');</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Album</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 40px; }
        form { background: white; padding: 20px; max-width: 400px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        input { width: 50%; padding: 8px; margin: 10px 0; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; background: white; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    </style>
</head>
<body>
    <style>
        nav {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 10px 30px;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            background-color: #fff;
            width: 104%;
            margin-left: -4%;
            margin-top: -45px;
        }

        ul {
            display: flex;
            list-style: none;
            gap: 20px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        li a {
            color: black;
            text-decoration: none;
            font-size: 17px;
            transition: color 0.3s;
        }

        li a:hover {
            color: #007bff;
        }

    
        .logo {
            position: relative;
            display: inline-block;
            margin-left: 20px;
        }

        .logo img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .logo img:hover {
            transform: scale(1.05);
        }

    
        .dropdown-menu {
            position: absolute;
            top: 10px; 
            right: 0;
            background-color: #fff;
            min-width: 120px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            color: black;
            padding: 10px;
            text-decoration: none;
            display: block;
            font-size: 14px;
            text-align: center;
        }

        .dropdown-item:hover {
            background-color: #f1f1f1;
        }

        .dropdown-item.log-out {
            border-top: 1px solid #ddd;
        }
        .action-buttons-container {
        padding: 20px 40px; 
         width: 100%;
        }

        .action-buttons-container button {
         padding: 15px 15px;
         font-size: medium;
         margin-left: 6px; 
         border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
        }
    </style>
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

<h2>Create Album</h2>

<form method="POST">
    <label>Album Name:</label>
    <input type="text" name="album_name" required>
    <button type="submit" name="create_album">Create</button>
</form>

<h3>Your Albums</h3>
<table>
    <tr>
        <th>Album Name</th>
        <th>Action</th>
    </tr>

    <?php
    $user_id = $_SESSION['user_id'];
    $albums = mysqli_query($con, "SELECT * FROM albums WHERE user_id='$user_id'");
    while ($row = mysqli_fetch_assoc($albums)) {
        echo "<tr>
                <td>{$row['album_name']}</td>
                <td><a href='add_photos.php?album_id={$row['album_id']}'>Add Photos</a></td>
              </tr>";
    }
    ?>
</table>

</body>
</html>
