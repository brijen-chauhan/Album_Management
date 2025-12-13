<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);

include "../INCLUDE/connection.php";

$user_id = $_SESSION['user_id'];

/* -------------------------------------------
   FETCH USER'S OWN ALBUMS
---------------------------------------------*/
$my_albums = $con->prepare("
    SELECT album_id, album_name, created_at 
    FROM albums 
    WHERE user_id = ?
    ORDER BY album_id DESC
");
$my_albums->bind_param("i", $user_id);
$my_albums->execute();
$my_albums = $my_albums->get_result();

/* -------------------------------------------
   FETCH ALBUMS SHARED WITH USER
---------------------------------------------*/
$shared_albums = $con->prepare("
    SELECT a.album_id, a.album_name, a.created_at
    FROM album_shares s
    JOIN albums a ON s.album_id = a.album_id
    WHERE s.shared_with_user_id = ?
    ORDER BY s.share_id DESC
");
$shared_albums->bind_param("i", $user_id);
$shared_albums->execute();
$shared_albums = $shared_albums->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link rel="stylesheet" href="users_dashbord.css">

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
}

/* Page container */
.container {
    width: 90%;
    margin: 30px auto;
}

/* Section Title */
h1 {
    margin: 20px 0;
    color: #222;
    text-align: center;
}

/* Album Grid */
.album-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
    margin-top: 55px;
    margin-left: 200px;
}

/* Album Card */
.album-card {
    background: white;
    padding: 0;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    cursor: pointer;
    transition: 0.2s;
}

.album-card:hover {
    transform: scale(1.04);
}

/* Thumbnail part */
.album-thumb {
    width: 100%;
    height: 160px;
    background: #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 50px;
}

/* Album Information */
.album-info {
    padding: 15px;
}

.album-info h3 {
    margin: 0;
}

.album-info small {
    color: #666;
}
</style>

</head>
<body>
      <nav>
        <div class="nav-brand">
            <p>Your Album's Dashboard</p>
        </div>
        <ul>
        <?php echo "Hello.. " . htmlspecialchars($_SESSION['name']); ?>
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
        <h2>Menu</h2>
        <ul>
            <li>
                <a href="create_album.php">Make Album</a>
                <a href="view.php">View Album</a>
                <a href="shared.php">Shared Album</a>
                <a href="competition.php">Competition</a>
                <a href="announcement.php">announcement</a>
            </li>
        </ul>
    </div>


<div class="container">

    <!-- ========================= USER ALBUMS ========================== -->
    <h2>Your Albums</h2>

    <div class="album-grid">
        <?php while($album = $my_albums->fetch_assoc()): ?>
        <div class="album-card" onclick="location.href='view.php?id=<?= $album['album_id'] ?>'">
            
            <div class="album-thumb">
                📁
            </div>

            <div class="album-info">
                <h3><?= htmlspecialchars($album['album_name']) ?></h3>
                <small>Created: <?= $album['created_at'] ?></small>
            </div>

        </div>
        <?php endwhile; ?>
    </div>


    <!-- ========================= SHARED ALBUMS ========================== -->
    <hr style="margin:50px -80px">

    <h1>Albums Shared With You</h1>

    <div class="album-grid">
        <?php while($share = $shared_albums->fetch_assoc()): ?>
        <div class="album-card" onclick="location.href='view_shared_album.php?id=<?= $share['album_id'] ?>'">

            <div class="album-thumb">
                📁
            </div>

            <div class="album-info">
                <h3><?= htmlspecialchars($share['album_name']) ?></h3>
                <small>Shared: <?= $share['created_at'] ?></small>
            </div>

        </div>
        <?php endwhile; ?>
    </div>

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
</script>

</body>
</html>
