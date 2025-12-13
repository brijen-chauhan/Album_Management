<?php include '../INCLUDE/nav.php';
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
   
    <div class="action-buttons-container">
    <button id="make-album-btn" href="create_album.php">Make Album</button>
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
