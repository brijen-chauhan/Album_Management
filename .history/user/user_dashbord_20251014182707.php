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
                    <img src="profile.png" alt="profile" onclick="toggleMenu()">
                   <div id="dropdown-menu" class="dropdown-menu hidden">
                    <a href="#" class="dropdown-item">Update</a>
                    <a href="#" class="dropdown-item log-out">Log_Out</a>
                </div>
                    </div>
            </div>
        </ul>
    </nav>
    <script>
            let drop = document.getElementById("drop");

            function toggleMenu(){
                drop.classList.toggle("open-menu");
            }
       
        
    </script>
</body>
</html>