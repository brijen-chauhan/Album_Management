<?PHP
include("../INCLUDE/backbutton.php");
?>
<body>
<style>
    
        body {
            background-color: #f0f0f0;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        nav {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 15px 30px;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            background-color: #fff;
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
            top: 50px; 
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
        .nav-brand {
    display: flex;
    justify-content: left;
    margin-right: 650px;
}

.nav-brand p {
    font-size: 1.4em;
    font-weight: bold;
    margin: 0;
    color: #5cb85c;
}
      
</style>
<nav>
         <div class="nav-brand">
                <p>Your Albums</p>
            </div>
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
    </body>

    <?php
include("../INCLUDE/backbutton.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$con = mysqli_connect("localhost", "root", "", "Album_Management");
if (!$con) {
    die("DB Connection Failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM albums WHERE user_id = '$user_id'";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Albums & Photos</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .album-card {
            width: 230px;
            background: #fff;
            padding: 12px;
            margin: 12px;
            border-radius: 6px;
            display: inline-block;
            vertical-align: top;
            box-shadow: 0 0 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .photo {
            width: 100px;
            height: 90px;
            object-fit: cover;
            margin: 5px;
            border-radius: 4px;
        }
        h3 {
            margin: 8px 0;
        }
    </style>
</head>

<body>

<h2>Your Albums and Photos</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($album = mysqli_fetch_assoc($result)) {

        $album_id = $album['album_id'];
        $album_name = $album['album_name'];

        echo "<div class='album-card'>";
        echo "<h3>$album_name</h3>";

        // Fetch photos from photos table
        $photoQuery = "SELECT * FROM photos WHERE album_id = '$album_id'";
        $photos = mysqli_query($con, $photoQuery);

        if (mysqli_num_rows($photos) > 0) {
            while ($photo = mysqli_fetch_assoc($photos)) {
                echo "<img src='".$photo['file_path']."' class='photo'>";
            }
        } else {
            echo "<p>No photos uploaded</p>";
        }

        echo "</div>";
    }
} else {
    echo "<p style='text-align:center;'>No albums found.</p>";
}
?>

</body>
</html>
