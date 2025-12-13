<?php
session_start();
include '../INCLUDE/connection.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Competitions</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f8ff;
      margin: 0;
      padding: 40px;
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

    ul {
      display: flex;
      list-style: none;
      gap: 20px;
      margin: 0;
      padding: 0;
      align-items: center;
    }

    li a {
      color: black;
      text-decoration: none;
      font-size: 17px;
      transition: color 0.3s;
    }

    li a:hover {
      color: #007bff;
    }

    .user-menu-wrapper {
      position: relative;
      display: inline-block;
      cursor: pointer;
    }

    .user-profile {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 6px 12px;
      border-radius: 8px;
      transition: background-color 0.2s ease;
    }

    .user-profile:hover { background-color: #f0f4f8; }

    .profile-image {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #e8ecf1;
      transition: all 0.3s ease;
    }

    .user-profile:hover .profile-image {
      border-color: #16a34a;
      box-shadow: 0 0 12px rgba(22, 163, 74, 0.2);
    }

   .dropdown-arrow {
  color: #64748b;
  transition: transform 0.3s ease;
}

.dropdown-arrow.rotate {
  transform: rotate(180deg);
}

/* Dropdown menu */
.dropdown-menu {
  position: absolute;
  top: 56px;
  right: 0;
  background: #fff;
  min-width: 220px;
  border-radius: 12px;
  box-shadow: 0 10px 32px rgba(0, 0, 0, 0.12);
  opacity: 0;
  transform: translateY(-12px);
  pointer-events: none;
  transition: all 0.3s ease;
  z-index: 1000;
  border: 1px solid #e8ecf1;
  overflow: hidden;
}

.dropdown-menu.show {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
}

.dropdown-item {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #475569;
  padding: 12px 16px;
  font-size: 14px;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s ease;
  border-left: 3px solid transparent;
}

.dropdown-item:hover {
  background-color: #f8fafc;
  color: #16a34a;
  border-left-color: #16a34a;
  padding-left: 13px;
}

.dropdown-item svg {
  flex-shrink: 0;
  transition: transform 0.2s ease;
}

.dropdown-item:hover svg {
  transform: translateX(3px);
}

.dropdown-divider {
  height: 1px;
  background: linear-gradient(to right, transparent, #e8ecf1, transparent);
}
.logout-item {
  color: #ef4444;
}

.logout-item:hover {
  background-color: #fef2f2;
  color: #dc2626;
  border-left-color: #dc2626;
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

    .sidebar ul li {
      margin: 10px 0;
      display: flex;
      flex-direction: column;
    }

    .sidebar ul li a {
      color: black;
      text-decoration: none;
      padding: 12px 20px;
      transition: 0.3s;
      font-size: 16px;
    }

    .sidebar ul li a:hover {
      background-color: #1abc9c;
      border-radius: 4px;
    }

    .nav-brand {
      display: flex;
      justify-content: left;
      margin-right: 650px;
    }

    .nav-brand p {
      font-size: 1.4em;
      font-weight: bold;
      margin: 0;
      color: #5cb85c;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-top: 100px;
    }

    .competition {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 20px;
      margin: 20px auto;
      width: 80%;
      max-width: 800px;
      transition: 0.3s;
    }

    .competition:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.15);
    }

    h3 { color: #007BFF; margin-bottom: 8px; }
    p { color: #444; }

    form {
      margin-top: 10px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    input[type="text"], input[type="file"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      background: #007BFF;
      color: #fff;
      border: none;
      padding: 8px 14px;
      border-radius: 5px;
      cursor: pointer;
      width: 50%;
      align-self: center;
    }

    button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  
</body>
</html>
<nav>
        <div class="nav-brand">
            <p>Your Album's Dashboard</p>
        </div>
        <ul>
      <?php
      
echo "Hello.. " . $_SESSION['name'];

       ?>
            <li>
                <div class="user-menu-wrapper" id="userMenu">
                    <div class="user-profile">
                        <img src="profile.png" alt="User Profile" class="profile-image" />
                        <svg class="dropdown-arrow" xmlns="http://www.w3.org/2000/svg" width="20" height="20" 
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" 
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>

                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="ajax/update.php" class="dropdown-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" 
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" 
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span>Update Profile</span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="../INCLUDE/logout.php" class="dropdown-item logout-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" 
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" 
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </li>
        </ul>
    </nav>

  <div class="sidebar">
    <h1>Menu</h1>
    <ul>
      <li>
        <a href="user_dashboard.php">Dashboard</a>
        <a href="create_album.php">Make Album</a>
        <a href="view.php">View Album</a>
        <a href="shared.php">Shared Album</a>
        <a href="announcement.php">announcement</a>
      </li>
    </ul>
  </div>

  <h2>Available Competitions</h2>

  <?php
  $sql = "SELECT * FROM competitions WHERE is_published = 1 ORDER BY date ASC";
  $result = $con->query($sql);

  if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      echo "
      <div class='competition'>
        <h3>{$row['title']}</h3>
        <p>{$row['description']}</p>
        <p><strong>Date:</strong> {$row['date']}</p>

        <form method='POST' action='participate.php' enctype='multipart/form-data'>
          <input type='hidden' name='competition_id' value='{$row['id']}'>
          <input type='text' name='user_name' value='".htmlspecialchars($_SESSION['name'] ?? '')."' placeholder='Enter your name' required>
          <input type='file' name='photo' accept='image/*' required>
          <button type='submit'>Upload & Join</button>
        </form>
      </div>";
    }
  } else {
    echo "<p style='text-align:center;'>No competitions available right now.</p>";
  }
  ?>
  <script>
  // handle user dropdown menu toggle
  const userMenu = document.getElementById("userMenu");
  const dropdown = document.getElementById("dropdownMenu");

  if (userMenu) {
    userMenu.addEventListener("click", function () {
      dropdown.classList.toggle("show");
    });

    window.addEventListener("click", function (e) {
      if (!userMenu.contains(e.target)) {
        dropdown.classList.remove("show");
      }
    });
  }
</script>
</body>
</html>
