<?php include '../INCLUDE/backbutton.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Album's</title>
    <link rel="STYLESHEET" href="users_dashbord.css">
</head>
<body>
    <nav>
        <ul>
            <li>
                <a href="#">How_To_Use</a>
            </li>
            <li>
                <a href="#">Contact_Us</a>
            </li>
            <div class="logo">
                    <img src="profile.png" alt="profile"  id="profile-trigger" onclick="toggleMenu()">
                   <div id="dropdown-menu" class="dropdown-menu hidden">
                    <a href="#" class="dropdown-item">Update</a>
                    <a href="#" class="dropdown-item log-out">Log_Out</a>
                </div>
                    </div>
            </div>
        </ul>
    </nav>
    <script>
           document.addEventListener('DOMContentLoaded', () => {
    const trigger = document.getElementById('profile-trigger');
    const menu = document.getElementById('dropdown-menu');

    trigger.addEventListener('click', (event) => {
        event.stopPropagation();
        menu.classList.toggle('hidden');
    });

    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target) && !trigger.contains(event.target)) {
            if (!menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
            }
        }
    });

    menu.addEventListener('click', (event) => {
        menu.classList.add('hidden');
    });
});
       
        
    </script>
</body>
</html>