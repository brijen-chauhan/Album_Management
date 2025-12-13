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
session_start();

$user_id = $_SESSION['user_id']; // Logged in user id

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die("DB Connection Failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM albums WHERE user_id = '$user_id'";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Albums</title>
    <style>
        .album-box {
            width: 200px;
            padding: 20px;
            margin: 10px;
            border: 1px solid #000;
            text-align: center;
            display: inline-block;
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body>

<h2>Your Albums</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $photos = $row['photo_path'];
        $album_id = $row['album_id'];
        
        echo "
        <div class='album-box'>
            <a href='view_photos.php?photo_path=$photos&album_id=$album_id'>
                <img src='folder_icon.png' width='100px'><br>
                ".$row['album_name']."
            </a>
        </div>";
    }
} else {
    echo "No albums found.";
}
?>

</body>
</html>
