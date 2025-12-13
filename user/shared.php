<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

include '../INCLUDE/connection.php';
include '../INCLUDE/check_session.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get shared albums (only active and not expired)
$albums_sql = "SELECT a.album_id, a.album_name, a.created_at, u.name as owner_name, 
               COUNT(p.photo_id) as photo_count,
               (SELECT photo_path FROM photos WHERE album_id = a.album_id LIMIT 1) as cover_photo,
               ash.expires_at, ash.status
               FROM album_shares ash
               JOIN albums a ON ash.album_id = a.album_id
               JOIN user_master u ON a.user_id = u.id
               LEFT JOIN photos p ON a.album_id = p.album_id
               WHERE ash.shared_with_user_id = ? 
               AND ash.status = 'active' 
               AND (ash.expires_at > NOW() OR ash.expires_at = '0000-00-00 00:00:00')
               GROUP BY a.album_id
               ORDER BY ash.expires_at DESC";

$albums_stmt = mysqli_prepare($con, $albums_sql);
if (!$albums_stmt) {
    die("Prepare failed: " . mysqli_error($con));
}

mysqli_stmt_bind_param($albums_stmt, "i", $user_id);
mysqli_stmt_execute($albums_stmt);
$albums_result = mysqli_stmt_get_result($albums_stmt);

if (!$albums_result) {
    die("Query failed: " . mysqli_error($con));
}

// Get individual photos shared with this user (not part of shared albums and active)
$photos_sql = "SELECT p.photo_id, p.photo_path, p.uploaded_at, a.album_name, u.name as owner_name,
               ps.shared_at, ps.expires_at, ps.status
               FROM photo_shares ps
               JOIN photos p ON ps.photo_id = p.photo_id
               JOIN albums a ON p.album_id = a.album_id
               JOIN user_master u ON ps.owner_id = u.id
               LEFT JOIN album_shares ash ON a.album_id = ash.album_id AND ash.shared_with_user_id = ?
               WHERE ps.shared_with_user_id = ? 
               AND ash.share_id IS NULL 
               AND ps.status = 'active' 
               AND (ps.expires_at > NOW() OR ps.expires_at = '0000-00-00 00:00:00')
               ORDER BY ps.shared_at DESC";

$photos_stmt = mysqli_prepare($con, $photos_sql);
if (!$photos_stmt) {
    die("Prepare failed: " . mysqli_error($con));
}

mysqli_stmt_bind_param($photos_stmt, "ii", $user_id, $user_id);
mysqli_stmt_execute($photos_stmt);
$photos_result = mysqli_stmt_get_result($photos_stmt);

if (!$photos_result) {
    die("Query failed: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shared with Me</title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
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

        .shared-container {
            margin-left: 250px;
            padding: 30px;
            margin-top: 100px; 
            background: #fafafa;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #666;
            font-size: 14px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 30px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-header h2 {
            font-size: 22px;
            color: #333;
        }

        .section-header .count {
            background: #667eea;
            color: white;
            padding: 3px 12px;
            border-radius: 15px;
            font-size: 14px;
        }

        .albums-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .album-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .album-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .album-cover {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .album-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .album-cover .no-photo {
            font-size: 60px;
            color: rgba(255,255,255,0.5);
        }

        .shared-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
        }

        .expiration-info {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 11px;
        }

        .album-info {
            padding: 20px;
        }

        .album-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .album-owner {
            font-size: 13px;
            color: #667eea;
            margin-bottom: 8px;
        }

        .album-meta {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 13px;
        }

        .photos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .photo-card {
            position: relative;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            cursor: pointer;
            aspect-ratio: 1;
        }

        .photo-card:hover {
            transform: translateY(-5px);
        }

        .photo-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 15px;
            color: white;
        }

        .photo-album-name {
            font-size: 13px;
            margin-bottom: 3px;
        }

        .photo-owner {
            font-size: 11px;
            opacity: 0.8;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #555;
        }

        .empty-state p {
            color: #777;
        }

        .lightbox {
            display: none;
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            align-items: center;
            justify-content: center;
        }

        .lightbox.active {
            display: flex;
        }

        .lightbox-content img {
            max-width: 90%;
            max-height: 90vh;
            object-fit: contain;
        }

        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 40px;
            color: white;
            cursor: pointer;
            z-index: 10000;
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

        .user-profile:hover {
            background-color: #f0f4f8;
        }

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

        @media (max-width: 768px) {
            .shared-container {
                margin-left: 0;
                padding: 20px;
            }

            .albums-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }

            .photos-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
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
                <a href="user_dashboard.php">Dashboard</a>
                <a href="create_album.php">Make Album</a>
                <a href="view.php">View Album</a>
                <a href="competition.php">Competition</a>
                <a href="announcement.php">announcement</a>
            </li>
        </ul>
    </div>

    <div class="shared-container">
        <div class="page-header">
            <h1>Shared with Me</h1>
            <p>Albums and photos that others have shared with you</p>
        </div>

        <!-- Shared Albums Section -->
        <div class="section-header">
            <h2>📁 Shared Albums</h2>
            <span class="count"><?php echo mysqli_num_rows($albums_result); ?></span>
        </div>

        <?php if (mysqli_num_rows($albums_result) > 0): ?>
            <div class="albums-grid">
                <?php while ($album = mysqli_fetch_assoc($albums_result)): ?>
                    <div class="album-card" onclick="window.location.href='view_shared_album.php?album_id=<?php echo $album['album_id']; ?>'">
                        <div class="album-cover">
                            <?php if ($album['cover_photo']): ?>
                                <img src="<?php echo htmlspecialchars($root.$album['cover_photo']); ?>" alt="Album Cover">
                            <?php else: ?>
                                <div class="no-photo">📷</div>
                            <?php endif; ?>
                            <span class="shared-badge">Shared</span>
                            <span class="expiration-info">Expires: <?php echo ($album['expires_at'] === '0000-00-00 00:00:00') ? 'Never' : date('M d', strtotime($album['expires_at'])); ?></span>
                        </div>
                        <div class="album-info">
                            <div class="album-name"><?php echo htmlspecialchars($album['album_name']); ?></div>
                            <div class="album-owner">By <?php echo htmlspecialchars($album['owner_name']); ?></div>
                            <div class="album-meta">
                                <span>📷 <?php echo $album['photo_count']; ?> photos</span>
                                <span><?php echo date('M d', strtotime($album['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📂</div>
                <h3>No Shared Albums</h3>
                <p>Albums shared with you will appear here</p>
            </div>
        <?php endif; ?>

        <!-- Shared Photos Section -->
        <div class="section-header">
            <h2>📷 Individual Shared Photos</h2>
            <span class="count"><?php echo mysqli_num_rows($photos_result); ?></span>
        </div>

        <?php if (mysqli_num_rows($photos_result) > 0): ?>
            <div class="photos-grid">
                <?php 
                while ($photo = mysqli_fetch_assoc($photos_result)): 
                ?>
                    <div class="photo-card" onclick="openLightbox('<?php echo htmlspecialchars($photo['photo_path']); ?>')">
                        <img src="<?php echo htmlspecialchars($root.$photo['photo_path']); ?>" alt="Shared Photo">
                        <span class="expiration-info" style="bottom: 10px; right: 10px; left: auto;">Expires: <?php echo ($photo['expires_at'] === '0000-00-00 00:00:00') ? 'Never' : date('M d', strtotime($photo['expires_at'])); ?></span>
                        <div class="photo-overlay">
                            <div class="photo-album-name">From: <?php echo htmlspecialchars($photo['album_name']); ?></div>
                            <div class="photo-owner">By <?php echo htmlspecialchars($photo['owner_name']); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">🖼️</div>
                <h3>No Shared Photos</h3>
                <p>Individual photos shared with you will appear here</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <span class="lightbox-close">×</span>
        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="Photo">
        </div>
    </div>

    <script>
        function openLightbox(photoPath) {
            document.getElementById('lightbox-img').src = '../' + photoPath;
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        document.querySelector('.lightbox-content').addEventListener('click', (e) => {
            e.stopPropagation();
        });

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
</body>
</html>

<?php
mysqli_stmt_close($albums_stmt);
mysqli_stmt_close($photos_stmt);
mysqli_close($con);
?>