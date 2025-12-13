<?php 
session_start(); 
if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
     if(isset($_SESSION['name'])){
                    echo "Hello" .$_SESSION['name'];
               }
}

// --- Database connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Fetch announcements ---
$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Album's</title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
        .announcement-section {
            margin-left: 280px; /* space after sidebar */
            margin-top: 120px;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            width: 70%;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }
        .announcement-section h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .announcement {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
        }
        .announcement small {
            display: block;
            color: #555;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-brand">
            <p>Your Album's Dashboard</p>
        </div>
        <ul>
               <?php 
               if(isset($_SESSION['name'])){
                    echo "Hello" .$_SESSION['name'];
               }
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

                        <a href="../home.php" class="dropdown-item logout-item">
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
        <h2>Menu</h2>
        <ul>
            <li>
                <a href="create_album.php">Make Album</a>
                <a href="view.php">View Album</a>
                <a href="shared.php">Shared Album</a>
            </li>
        </ul>
    </div>

    <!-- 🧩 Announcements Section -->
    <div class="announcement-section">
        <h2>Latest Announcements:-</h2>
        <?php if ($announcements->num_rows > 0): ?>
            <?php while ($a = $announcements->fetch_assoc()): ?>
                <div class="announcement">
                    <?= $a['content'] ?>
                    <small>Posted on <?= date('d M Y, h:i A', strtotime($a['created_at'])) ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No announcements yet.</p>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const userMenu = document.getElementById('userMenu');
            const dropdownMenu = document.getElementById('dropdownMenu');
            const dropdownArrow = userMenu.querySelector('.dropdown-arrow');

            userMenu.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
                dropdownArrow.classList.toggle('rotate');
            });

            document.addEventListener('click', () => {
                dropdownMenu.classList.remove('show');
                dropdownArrow.classList.remove('rotate');
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    dropdownMenu.classList.remove('show');
                    dropdownArrow.classList.remove('rotate');
                }
            });
        });
         // Store original state to detect back button
    const originalState = { protected: true };
    history.pushState(originalState, null, location.href);

    // Handle back button
    window.onpopstate = function (event) {
      if (event.state && event.state.protected) {
        history.pushState(originalState, null, location.href);
      } else {
        const confirmLogout = confirm("Are you sure you want to leave? Click OK to logout or Cancel to stay.");
        if (confirmLogout) {
          window.location.href = "../INCLUDE/logout.php";
        } else {
          history.pushState(originalState, null, location.href);
        }
      }
    };

    // Prevent caching and force refresh on back navigation
    window.addEventListener("pageshow", function (event) {
      if (event.persisted) {
        window.location.reload();
      }
    });

    // Additional security: Check session on page visibility change
    document.addEventListener("visibilitychange", function () {
      if (document.visibilityState === "visible") {
        // Page became visible - session should still be active
        // Optional: You can add an AJAX call to verify session is still valid
      }
    });
    </script>
</body>
</html>
