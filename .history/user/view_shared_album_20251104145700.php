<?php
include '../INCLUDE/connection.php';


$token = $_GET['token'] ?? '';

if (!$token) {
    die("Invalid or missing token.");
}

$stmt = $conn->prepare("SELECT a.*, s.expires_at, s.status FROM album_shares s 
                        JOIN albums a ON s.album_id = a.album_id
                        WHERE s.share_token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Invalid share link.");
}

$data = $result->fetch_assoc();

// Check expiry
if ($data['status'] === 'expired' || strtotime($data['expires_at']) < time()) {
    $conn->query("UPDATE album_shares SET status='expired' WHERE share_token='$token'");
    die("This album link has expired.");
}

// Fetch album photos
$album_id = $data['album_id'];
$photos = $conn->query("SELECT * FROM photos WHERE album_id = $album_id");

echo "<h2>{$data['album_name']}</h2>";
while ($row = $photos->fetch_assoc()) {
    echo "<img src='{$row['photo_path']}' width='200' style='margin:10px;'>";
}
?>

if (!isset($_SESSION['user_id']) || !isset($_GET['album_id'])) {
    header('Location: shared.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$album_id = intval($_GET['album_id']);

// Verify user has access to this album
$access_sql = "SELECT a.album_name, a.created_at, u.name as owner_name, u.email as owner_email
               FROM album_shares ash
               JOIN albums a ON ash.album_id = a.album_id
               JOIN user_master u ON a.user_id = u.id
               WHERE ash.album_id = ? AND ash.shared_with_user_id = ?";
$access_stmt = mysqli_prepare($con, $access_sql);
mysqli_stmt_bind_param($access_stmt, "ii", $album_id, $user_id);
mysqli_stmt_execute($access_stmt);
$access_result = mysqli_stmt_get_result($access_stmt);

if (mysqli_num_rows($access_result) == 0) {
    header('Location: shared.php');
    exit();
}

$album = mysqli_fetch_assoc($access_result);

// Get all photos in this album
$photos_sql = "SELECT photo_id, photo_path, uploaded_at FROM photos WHERE album_id = ? ORDER BY uploaded_at DESC";
$photos_stmt = mysqli_prepare($con, $photos_sql);
mysqli_stmt_bind_param($photos_stmt, "i", $album_id);
mysqli_stmt_execute($photos_stmt);
$photos_result = mysqli_stmt_get_result($photos_stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($album['album_name']); ?> - Shared Album</title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
        .photos-container {
            margin-left: 250px;
            padding: 30px;
            margin-top: 80px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .album-header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .shared-badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .album-header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }

        .owner-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .owner-info strong {
            color: #667eea;
        }

        .album-meta {
            color: #999;
            font-size: 13px;
        }

        .photos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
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
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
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
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            padding: 15px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .photo-card:hover .photo-overlay {
            opacity: 1;
        }

        .photo-date {
            color: white;
            font-size: 12px;
        }

        .no-photos {
            text-align: center;
            padding: 80px 20px;
            color: #666;
        }

        .no-photos-icon {
            font-size: 100px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        /* Lightbox */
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

        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
        }

        .lightbox-content img {
            max-width: 100%;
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

        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 50px;
            color: white;
            cursor: pointer;
            padding: 20px;
            user-select: none;
        }

        .lightbox-prev {
            left: 20px;
        }

        .lightbox-next {
            right: 20px;
        }

        @media (max-width: 768px) {
            .photos-container {
                margin-left: 0;
                padding: 20px;
            }

            .photos-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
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
    </style>
</head>
<body>
    <nav>
        <div class="nav-brand">
            <p>Your Album's Dashboard</p>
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

    <div class="sidebar">
        <h2>Menu</h2>
        <ul>
            <li>
                <a href="create_album.php">Make_album</a>
                <a href="view.php">View_album</a>
                <a href="shared.php" style="background: rgba(255,255,255,0.1);">Shared_album</a>
            </li>
        </ul>
    </div>

    <div class="photos-container">
        <a href="shared.php" class="back-link">← Back to Shared Content</a>
        
        <div class="album-header">
            <span class="shared-badge">🔗 Shared Album</span>
            <h1><?php echo htmlspecialchars($album['album_name']); ?></h1>
            <div class="owner-info">
                <span>Shared by <strong><?php echo htmlspecialchars($album['owner_name']); ?></strong></span>
                <span>•</span>
                <span><?php echo htmlspecialchars($album['owner_email']); ?></span>
            </div>
            <div class="album-meta">
                <?php echo mysqli_num_rows($photos_result); ?> photos • 
                Created on <?php echo date('F d, Y', strtotime($album['created_at'])); ?>
            </div>
        </div>

        <?php if (mysqli_num_rows($photos_result) > 0): ?>
            <div class="photos-grid">
                <?php 
                $photos_array = [];
                while ($photo = mysqli_fetch_assoc($photos_result)): 
                    $photos_array[] = $photo;
                ?>
                    <div class="photo-card" onclick="openLightbox(<?php echo $photo['photo_id']; ?>)">
                        <img src="<?php echo htmlspecialchars($root.$photo['photo_path']); ?>" 
                             alt="Photo"
                             data-photo-id="<?php echo $photo['photo_id']; ?>">
                        <div class="photo-overlay">
                            <p class="photo-date"><?php echo date('M d, Y', strtotime($photo['uploaded_at'])); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-photos">
                <div class="no-photos-icon">📷</div>
                <h2>No Photos in This Album</h2>
                <p>This shared album is currently empty.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox">
        <span class="lightbox-close" onclick="closeLightbox()">×</span>
        <span class="lightbox-nav lightbox-prev" onclick="changePhoto(-1)">‹</span>
        <span class="lightbox-nav lightbox-next" onclick="changePhoto(1)">›</span>
        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="Photo">
        </div>
    </div>

    <script>
        const photos = <?php echo json_encode($photos_array); ?>;
        let currentPhotoIndex = 0;

        function openLightbox(photoId) {
            currentPhotoIndex = photos.findIndex(p => p.photo_id == photoId);
            if (currentPhotoIndex !== -1) {
                showPhoto(currentPhotoIndex);
                document.getElementById('lightbox').classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function showPhoto(index) {
            if (index >= 0 && index < photos.length) {
                document.getElementById('lightbox-img').src = '../' + photos[index].photo_path;
                currentPhotoIndex = index;
            }
        }

        function changePhoto(direction) {
            let newIndex = currentPhotoIndex + direction;
            if (newIndex < 0) newIndex = photos.length - 1;
            if (newIndex >= photos.length) newIndex = 0;
            showPhoto(newIndex);
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (document.getElementById('lightbox').classList.contains('active')) {
                if (e.key === 'ArrowLeft') changePhoto(-1);
                if (e.key === 'ArrowRight') changePhoto(1);
                if (e.key === 'Escape') closeLightbox();
            }
        });

        // Close on background click
        document.getElementById('lightbox').addEventListener('click', (e) => {
            if (e.target.id === 'lightbox') closeLightbox();
        });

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

<?php
mysqli_stmt_close($access_stmt);
mysqli_stmt_close($photos_stmt);
mysqli_close($con);
?>