<?php 
include '../INCLUDE/connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all shared albums
$sql = "SELECT a.album_id, a.album_name, a.created_at, 
               u.name AS owner_name,
               COUNT(p.photo_id) AS photo_count,
               (SELECT photo_path FROM photos WHERE album_id = a.album_id LIMIT 1) AS cover_photo
        FROM album_shares s
        JOIN albums a ON s.album_id = a.album_id
        JOIN users u ON a.user_id = u.user_id
        LEFT JOIN photos p ON a.album_id = p.album_id
        WHERE s.shared_with_user_id = ? AND s.status = 'active'
        GROUP BY a.album_id
        ORDER BY a.created_at DESC";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// ---------------------- NAVBAR FUNCTION ----------------------
function showNavbar() { ?>
    <nav>
        <div class="nav-brand">
            <p>Shared Albums</p>
        </div>
        <ul>
            <li><a href="#">How_To_Use</a></li>
            <li><a href="#">Contact_Us</a></li>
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

    <script>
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
    </script>
<?php } 

// ---------------------- SIDEBAR FUNCTION ----------------------
function showSidebar() { ?>
    <div class="sidebar">
        <h2>Menu</h2>
        <ul>
            <li>
                <a href="user_dashbord.php">Dashboard</a>
                <a href="create_album.php">Make Album</a>
                <a href="view_album.php">View Album</a>
                <a href="shared_album.php">Shared Album</a>
            </li>
        </ul>
    </div>
<?php } ?>
<!-- END PHP FUNCTIONS -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shared Albums</title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; }
        nav {
            background: #fdebd0;
            padding: 10px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .nav-brand p { font-size: 20px; font-weight: bold; color: #16a34a; }
        nav ul { list-style: none; display: flex; gap: 20px; align-items: center; margin: 0; }
        nav ul li a { text-decoration: none; color: #000; font-weight: 500; }

        .sidebar {
            background: #fdebd0;
            position: fixed;
            left: 0;
            top: 60px;
            width: 230px;
            height: 100vh;
            padding: 20px;
        }
        .sidebar h2 { margin-bottom: 20px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li a {
            display: block;
            text-decoration: none;
            color: #000;
            padding: 10px 0;
            font-weight: 500;
        }
        .sidebar ul li a:hover { color: #16a34a; }

        .albums-container { margin-left: 260px; padding: 100px 30px; }
        .albums-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }
        .album-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: 0.3s;
            cursor: pointer;
        }
        .album-card:hover { transform: translateY(-5px); }
        .album-cover img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .album-info { padding: 15px; }
        .album-name { font-weight: 600; font-size: 16px; color: #333; }
        .album-meta {
            display: flex; justify-content: space-between; font-size: 13px; color: #777; margin-top: 5px;
        }
        .no-albums { text-align: center; padding: 50px; color: #555; }
        .no-albums-icon { font-size: 70px; }
        .create-album-btn {
            background: #16a34a; color: white; padding: 10px 25px; border-radius: 20px;
            text-decoration: none; font-weight: 600;
        }

        .user-menu-wrapper { position: relative; display: inline-block; cursor: pointer; }
        .user-profile { display: flex; align-items: center; gap: 10px; }
        .profile-image { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #ccc; }
        .dropdown-menu {
            position: absolute; top: 50px; right: 0;
            background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            opacity: 0; pointer-events: none; transform: translateY(-10px);
            transition: all 0.3s;
        }
        .dropdown-menu.show { opacity: 1; pointer-events: auto; transform: translateY(0); }
        .dropdown-item { display: flex; align-items: center; padding: 10px 15px; text-decoration: none; color: #333; }
        .dropdown-item:hover { background: #f8fafc; color: #16a34a; }
        .logout-item { color: #ef4444; }
        .logout-item:hover { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>

<?php showNavbar(); ?>
<?php showSidebar(); ?>

<div class="albums-container">
    <h1>Albums Shared With You</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="albums-grid">
            <?php while ($album = mysqli_fetch_assoc($result)): ?>
                <div class="album-card" onclick="window.location.href='shared_photos.php?album_id=<?php echo $album['album_id']; ?>'">
                    <div class="album-cover">
                        <?php if ($album['cover_photo']): ?>
                            <img src="<?php echo htmlspecialchars($album['cover_photo']); ?>" alt="Album Cover">
                        <?php else: ?>
                            <div class="no-photo">📁</div>
                        <?php endif; ?>
                    </div>
                    <div class="album-info">
                        <div class="album-name"><?php echo htmlspecialchars($album['album_name']); ?></div>
                        <div class="album-meta">
                            <span><?php echo $album['photo_count']; ?> photos</span>
                            <span>By <?php echo htmlspecialchars($album['owner_name']); ?></span>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="no-albums">
            <div class="no-albums-icon">📷</div>
            <h2>No Shared Albums Yet</h2>
            <p>When someone shares an album with you, it’ll appear here.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($con);
?>
