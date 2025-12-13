<?php
  
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['user_id'])) {
  $user_id = intval($_POST['user_id']);
  $status = intval($_POST['status']);

  $update_sql = "UPDATE user_master SET status = $status WHERE id = $user_id";
  if ($conn->query($update_sql)) {
    echo "success";
  } else {
    echo "error";
  }
  exit;
}

$sql = "SELECT * FROM user_master";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users</title>

    <link rel="stylesheet" href="admin_dashbord.css">
</head>
<body>
    <div class="sidebar">
        <h2>Menu</h2>
        <ul>
            <li><a href="ajax/manage_user.php">Manage_User</a></li>
            
        </ul>
    </div>

    <div class="main-content">
        <nav>
            <div class="nav-brand">
                <p>Admin Dashboard</p>
            </div>
            <a href="admin_login.php" class="logout-button">Log Out</a>
        </nav>
 </div>
</body>
</html>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 50px;
    }

    h2 {
      text-align: center;
      color: #222;
      margin-bottom: 40px;
    }

    table {
      width: 90%;
      margin: 0 auto;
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

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #eaf3ff;
      color: deepskyblue;
      transition: background-color 0.3s;
    }
  </style>
</head>
<body>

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

  <script>
    document.querySelectorAll(".user-status").forEach(checkbox => {
      checkbox.addEventListener("change", function() {
        const userId = this.getAttribute("data-id");
        const status = this.checked ? 1 : 0;

        fetch("manage_user.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `user_id=${userId}&status=${status}`
        })
        .then(response => response.text())
        .then(data => {
          if (data.trim() === "success") {
            console.log("User status updated successfully");
          } else {
            alert("Error saving changes. Try again.");
          }
        })
        .catch(() => alert("Something went wrong!"));
      });
    });
  </script>

</body>
</html>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Album'S Dashboard</title>
  