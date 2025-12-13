<?php include '../INCLUDE/backbutton.php';
session_start(); 
if (!isset($_SESSION['user_id'])) {
    header('user_login.php');
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Album's</title>
    <link rel="stylesheet" href="users_dashbord.css">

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
     <div class="sidebar">
        <h2>Menu</h2>
        <ul>
            <li><a href="ajax/manage_user.php">Make_album</a></li>
             <li><a href="ajax/manage_user.php">view_album</a></li>
            
        </ul>
</div>
    <div class="action-buttons-container">
    <button id="make-album-btn" href="create_album.php">Make Album</button>
</div>
<div class="action-buttons-container">
    <button id="make-album-btn" href="view_album.php">view Album</button>
</div>

    <script>
        document.getElementById('make-album-btn').addEventListener('click', () => {
    window.location.href = 'create_album.php';
        });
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
