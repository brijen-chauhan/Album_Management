<header class="aa">
    <button class="back" onclick="history.back()">Back</button>
</header>
<style>
    .back {
    position: fixed;       
    top: 10px;       
    left: 10px;
    padding: 8px 15px;
    font-size: 16px;
    font-weight: bold;
    background-color: lightblue;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;       
}

.back:hover {
    background-color: deepskyblue;  
}

.aa {

    position: fixed;
    top: 0;
    left: 0;
    width: 100%;  
    height: 50px; 
}
</style>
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

