<?php include "INCLUDE/connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Album_Management</title>
  <link rel="stylesheet" href="home.css">
  
</head>
<body>
  <div class="container">
    <h1>Album_Management</h1>
    <a href="<?php echo $admin;?>admin_login.php">👥 Admin Login</a>
    <a href="<?php echo $user;?>user_login.php">👥 User Login</a>
  </div>
</body>
</html>