<?php
session_start();

// (Optional) You can check admin login here if you have session validation.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle new announcement submission
if (isset($_POST['submit'])) {
  $content = trim($_POST['announcement']);
  if (!empty($content)) {
    $stmt = $conn->prepare("INSERT INTO announcements (content) VALUES (?)");
    $stmt->bind_param("s", $content);
    $stmt->execute();
    $stmt->close();
  }
}

// Handle delete action
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM announcements WHERE id = $id");
  header("Location: announcement.php");
  exit();
}

// Fetch announcements
$result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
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
      margin-bottom: 20px;
    }
    .back-btn {
      display: inline-block;
      background: #6c757d;
      color: white;
      padding: 10px 18px;
      border-radius: 5px;
      text-decoration: none;
      margin-bottom: 20px;
      transition: background 0.2s;
    }
    .back-btn:hover {
      background: #5a6268;
    }
    form {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 40px;
    }
    textarea {
      width: 100%;
      min-height: 150px;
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
      margin-bottom: 15px;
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
  </style>
</head>
<body>

  <a href="admin_dashboard.php" class="back-btn">← Back</a>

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
