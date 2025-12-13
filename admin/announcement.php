<?php
session_start();

// (Optional) You can check admin login here if you have session validation.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "album_management";

$con = new mysqli($servername, $username, $password, $dbname);
if ($con->connect_error) {
  die("Connection failed: " . $con->connect_error);
}

// Handle new announcement submission
if (isset($_POST['submit'])) {
  $content = trim($_POST['announcement']);
  if (!empty($content)) {
    $stmt = $con->prepare("INSERT INTO announcements (content) VALUES (?)");
    $stmt->bind_param("s", $content);
    $stmt->execute();
    $stmt->close();
  }
}

// Handle delete action
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $con->query("DELETE FROM announcements WHERE id = $id");
  header("Location: announcement.php");
  exit();
}

// Fetch announcements
$result = $con->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Announcements</title>
  <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background: #f5f7fa;
    }
    h2 {
      color: #333;
      text-align: center;
      margin-top: -84px;
    }
    
    form {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 40px;
      margin-left: 230px;
    }
    textarea {
      width: 100%;
      height: 250px;
    }
    button {
      padding: 10px 20px;
      background: #007bff;
      border: none;
      color: white;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover {
      background: #0056b3;
    }
    .announcement-box {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      margin-bottom: 50px;
      margin-left: 230px;
      position: relative;
    }
    .announcement-box small {
      color: #555;
      display: block;
      margin-top: 10px;
    }
    .delete-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      background: #dc3545;
      color: white;
      border: none;
      border-radius: 4px;
      padding: 6px 10px;
      cursor: pointer;
    }
    .delete-btn:hover {
      background: #b02a37;
    }
   
 .sidebar {
  position: fixed;
  top: 70px;
  left: 0;
  width: 230px;
  height: calc(100vh - 70px);
  background: antiquewhite;
  padding-top: 20px;
  box-shadow: 2px 0 6px rgba(0,0,0,0.05);
}

.sidebar h1 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 22px;
  border-bottom: 1px solid rgba(255,255,255,0.2);
  padding-bottom: 10px;
}
.sidebar ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.sidebar ul li {
  margin: 10px 0;
}
.sidebar ul li a {
  color: black;
  text-decoration: none;
  padding: 12px 20px;
  display: block;
  transition: 0.3s;
  font-size: 16px;

}

.sidebar ul li a:hover {
  background-color: #1abc9c;
  border-radius: 4px;
}

.main-content {
    margin-left: 220px;
    min-height: 15vh;
}

        nav {
  position: fixed;
  top: 0;
  left: 0;
  width: 95%;
  height: 70px;
  background: antiquewhite;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 40px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  z-index: 1000;
}
.nav-brand {
    display: flex;
    align-items: center;
}

.nav-brand p {
    font-size: 1.4em;
    font-weight: bold;
    margin: 0;
    color: #5cb85c;
}

.logout-button {
    text-decoration: none;
    color: white;
    background-color: #ff4d4d;
    padding: 8px 15px;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.logout-button:hover {
    background-color: #cc0000;
}

  </style> <a href="admin_dashbord.php" class="back-btn">← Back</a>
</head>
<body>
 
<div class="main-content">
        <nav>
            <div class="nav-brand">
                <p>Admin Dashboard</p>
            </div>
            <a href="admin_login.php" class="logout-button">Log Out</a>
        </nav>
 </div>
 <div class="sidebar">
        <h1>Menu</h1>
        <ul>
         <li><a href="admin_dashbord.php">Dashboard</a>
         <li><a href="manage_competition.php">manage_compitation</a>
         <li><a href="manage_user.php">manage_user</a>
        </ul>
</div>
 
  <h2>Manage Announcements</h2>

  <!-- Add new announcement -->
  <form method="POST" action="">
    <textarea name="announcement" required></textarea>
    <script>CKEDITOR.replace('announcement');</script>
    <button type="submit" name="submit">Post Announcement</button>
  </form>

  <!-- Existing announcements -->
  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="announcement-box">
        <?= $row['content'] ?>
        <small>Posted on <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></small>
        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this announcement?')">
          <button class="delete-btn">Delete</button>
        </a>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No announcements yet.</p>
  <?php endif; ?>

</body>
</html>
