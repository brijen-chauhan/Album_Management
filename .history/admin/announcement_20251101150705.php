<?php
// --- Database connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// --- Create table if not exists ---
$conn->query("CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content LONGTEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// --- Save announcement ---
if (isset($_POST['save'])) {
  $announcement = $conn->real_escape_string($_POST['announcement']);
  if (!empty(trim($announcement))) {
    $sql = "INSERT INTO announcements (content) VALUES ('$announcement')";
    $conn->query($sql);
    echo "<script>alert('Announcement posted successfully!');</script>";
  } else {
    echo "<script>alert('Please write something before posting.');</script>";
  }
}

// --- Fetch existing announcements ---
$result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Announcement</title>
  <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8fafc;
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
      margin: 40px auto;
      background: white;
      padding: 20px 25px;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    textarea {
      width: 100%;
    }
    button {
      background-color: #007bff;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background-color: #0056b3;
    }
    h2 {
      color: #333;
      text-align: center;
      margin-bottom: 30px;
    }
    .announcement-list {
      margin-top: 30px;
    }
    .announcement {
      background: #f1f5f9;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border-left: 4px solid #007bff;
    }
    .announcement small {
      display: block;
      margin-top: 8px;
      color: #555;
      font-size: 13px;
    }
  </style>
</head>
<body>

  <nav>
    <h3>Admin – Post Announcement</h3>
    <a href="admin_dashboard.php" class="logout-button">Back</a>
  </nav>

  <div class="container">
    <h2>Create New Announcement</h2>
    <form method="POST">
      <textarea name="announcement" id="announcement" rows="6"></textarea>
      <br><br>
      <button type="submit" name="save">Post Announcement</button>
    </form>

    <div class="announcement-list">
      <h2>Previous Announcements</h2>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="announcement">
            <?= $row['content'] ?>
            <small>Posted on <?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></small>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No announcements yet.</p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    CKEDITOR.replace('announcement');
  </script>

</body>
</html>
