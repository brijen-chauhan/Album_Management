<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: user_login.php");
  exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT message FROM admin_content WHERE id = 1");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f7f9fc;
      margin: 0;
      padding: 0;
    }
    nav {
      background-color: #007bff;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logout-button {
      background: #ff4444;
      color: white;
      padding: 8px 15px;
      text-decoration: none;
      border-radius: 6px;
    }
    .container {
      width: 80%;
      margin: 60px auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    h2 {
      color: #007bff;
    }
  </style>
</head>
<body>

  <nav>
    <h3>User Dashboard</h3>
    <a href="logout.php" class="logout-button">Logout</a>
  </nav>

  <div class="container">
    <h2>Admin Announcement</h2>
    <div>
      <?= $row['message'] ? $row['message'] : '<p>No announcements yet.</p>'; ?>
    </div>
  </div>

</body>
</html>
