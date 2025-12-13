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
                    <img src="profile.png" alt="profile" onclick="toggledropdown()">
                    <div class="drop" id="drop">
                        <a href="#">Update</a>
                        <a href="#">Log_Out</a>
                    </div>
            </div>
        </ul>
    </nav>
    <script>

        function dropdown() {
            document.getElementById("drop").classList.toggledropdown("show");
        }

             window.onclick = function(event) {
      if (!event.target.matches('.profile')) {
        const dropdowns = document.getElementsByClassName("drop");
        for (let i = 0; i < dropdowns.length; i++) {
          const openDropdown = dropdowns[i];
          if (openDropdown.classList.contains('show')) {
            openDropdown.classList.remove('show');
          }
        }
      }
    }
        
    </script>
</body>
</html>