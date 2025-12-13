<?php 
session_start(); 
if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Albums</title>
    <link rel="stylesheet" href="users_dashbord.css">
</head>
<body>

    <nav>
        <div class="nav-brand">
            <p>Your Album's Dashboard</p>
        </div>
        <ul>
            <li><a href="#">How_To_Use</a></li>
            <li><a href="#">Contact_Us</a></li>
            <li>
                <div class="logo">
                    <img src="profile.png" id="profile-trigger" alt="Profile">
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
            <li><a href="create_album.php">Make Album</a></li>
            <li><a href="view.php">View Album</a></li>
            <li><a href="shared.php">Shared Album</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Welcome to Your Dashboard</h2>
        <button id="make-album-btn">Make New Album</button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // "Make Album" button click
            const makeAlbumBtn = document.getElementById('make-album-btn');
            if (makeAlbumBtn) {
                makeAlbumBtn.addEventListener('click', () => {
                    window.location.href = 'create_album.php';
                });
            }

            // Dropdown toggle
            const trigger = document.getElementById('profile-trigger');
            const menu = document.getElementById('dropdown-menu');

            if (trigger && menu) {
                trigger.addEventListener('click', (event) => {
                    event.stopPropagation();
                    menu.classList.toggle('show');
                });

                document.addEventListener('click', (event) => {
                    if (!menu.contains(event.target) && !trigger.contains(event.target)) {
                        menu.classList.remove('show');
                    }
                });
            }
        });
    </script>

</body>
</html>
