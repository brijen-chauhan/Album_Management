<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

/* ======= Update User Login Access ======= */
if (isset($_POST['user_id'])) {
  $user_id = intval($_POST['user_id']);
  $status = intval($_POST['status']);
  $update_sql = "UPDATE user_master SET status = $status WHERE id = $user_id";
  echo $conn->query($update_sql) ? "success" : "error";
  exit;
}

/* ======= Save CKEditor Announcement ======= */
if (isset($_POST['save_announcement'])) {
  $announcement = $conn->real_escape_string($_POST['announcement']);
  $conn->query("UPDATE admin_content SET message = '$announcement' WHERE id = 1");
  echo "<script>alert('Announcement updated successfully!');</script>";
}

/* ======= Fetch Users ======= */
$sql = "SELECT * FROM user_master";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f7f9fc;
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
    h2 {
      text-align: center;
      color: #222;
      margin: 40px 0 20px;
    }
    table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
      overflow: hidden;
    }
    th, td {
      padding: 14px 16px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #007bff;
      color: white;
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: 0.5px;
    }
    tr:nth-child(even) { background-color: #f9f9f9; }
    tr:hover { background-color: #eaf3ff; }
    form {
      width: 90%;
      margin: 40px auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    button {
      background-color: #007bff;
      color: white;
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover { background-color: #0056b3; }
  </style>
</head>
<body>

  <nav>
    <h3>Admin Dashboard</h3>
    <a href="admin_login.php" class="logout-button">Log Out</a>
  </nav>

  <h2>Registered Users</h2>
  <table>
    <tr>
      <th>Name</th>
      <th>Contact</th>
      <th>Address</th>
      <th>Gender</th>
      <th>Email</th>
      <th>Password</th>
      <th>Allow Login</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $checked = $row['status'] ? 'checked' : '';
        echo "<tr>
          <td>{$row['name']}</td>
          <td>{$row['contact']}</td>
          <td>{$row['address']}</td>
          <td>{$row['gender']}</td>
          <td>{$row['email']}</td>
          <td>{$row['password']}</td>
          <td><input type='checkbox' class='user-status' data-id='{$row['id']}' $checked></td>
        </tr>";
      }
    } else {
      echo "<tr><td colspan='7' style='text-align:center;'>No users found</td></tr>";
    }
    ?>
  </table>

  <form method="POST" action="">
    <h2>Post Announcement</h2>
    <textarea name="announcement" id="announcement" rows="6" cols="80"></textarea>
    <br><br>
    <button type="submit" name="save_announcement">Save Announcement</button>
  </form>

  <script>
    CKEDITOR.replace('announcement');

    document.querySelectorAll(".user-status").forEach(checkbox => {
      checkbox.addEventListener("change", function() {
        const userId = this.getAttribute("data-id");
        const status = this.checked ? 1 : 0;
        fetch("admin_dashboard.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `user_id=${userId}&status=${status}`
        })
        .then(response => response.text())
        .then(data => {
          if (data.trim() !== "success") alert("Error updating user status.");
        })
        .catch(() => alert("Something went wrong!"));
      });
    });
  </script>

</body>
</html>
