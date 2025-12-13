<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Album's Dashboard</title>
  <link rel="stylesheet" href="admin_dashbord.css">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Menu</h2>
    <ul>
      <li><a href="#">Manage_User</a></li>
      <li><a href="#">My Albums</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Navbar -->
    <nav>
      <div class="nav-brand">Your Album's Dashboard</div>
      <a href="admin_login.php" class="logout-button">Log Out</a>
    </nav>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
      <h2>Album Data Summary</h2>
      <table>
        <tr>
          <th>User Name</th>
          <th>Album Name</th>
          <th>Shared Album</th>
          <th>Expire Date</th>
        </tr>
      </table>
    </div>
  </div>
</body>
</html>
