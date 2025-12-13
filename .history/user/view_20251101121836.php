<?php 
include '../INCLUDE/backbutton.php';
include '../INCLUDE/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all albums for the logged-in user with photo count
$sql = "SELECT a.album_id, a.album_name, a.created_at, 
        COUNT(p.photo_id) as photo_count,
        (SELECT photo_path FROM photos WHERE album_id = a.album_id LIMIT 1) as cover_photo
        FROM albums a 
        LEFT JOIN photos p ON a.album_id = p.album_id 
        WHERE a.user_id = ? 
        GROUP BY a.album_id 
        ORDER BY a.created_at DESC";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Albums</title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
        .albums-container {
            margin-left: 250px;
            padding: 30px;
            margin-top: 80px;
        }

        .albums-header {
            margin-bottom: 30px;
        }

        .albums-header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 10px;
        }

        .albums-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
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

        .album-info {
            padding: 20px;
        }

        .album-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .album-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #666;
            font-size: 14px;
        }

        .photo-count {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .photo-count::before {
            content: "📷";
        }

        .album-date {
            font-size: 12px;
            color: #999;
        }

        .no-albums {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-albums-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .no-albums h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #555;
        }

        .no-albums p {
            margin-bottom: 25px;
            color: #777;
        }

        .create-album-btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: transform 0.2s ease;
        }

        .create-album-btn:hover {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .albums-container {
                margin-left: 0;
                padding: 20px;
                margin-top: 70px;
            }

            .albums-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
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
                <div class="logo">
                    <img src="profile.png" id="profile-trigger">
                    <div id="dropdown-menu" class="dropdown-menu">
                        <a href="ajax/update.php" class="dropdown-item">Update</a>
                        <a href="user_login.php" class="dropdown-item log-out">Log Out</a>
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
                <a href="view.php" style="background: rgba(255,255,255,0.1);">View_album</a>
                <a href="shared.php">Shared_album</a>
            </li>
        </ul>
    </div>

    <div class="albums-container">
        <div class="albums-header">
            <h1>My Albums</h1>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="albums-grid">
                <?php while ($album = mysqli_fetch_assoc($result)): ?>
                    <div class="album-card" onclick="window.location.href='album_photos.php?album_id=<?php echo $album['album_id']; ?>'">
                        <div class="album-cover">
                            <?php if ($album['cover_photo']): ?>
                                <img src="<?php echo  htmlspecialchars($root.$album['cover_photo']); ?>" alt="Album Cover">
                            <?php else: ?>
                                <div class="no-photo">📁</div>
                            <?php endif; ?>
                        </div>
                        <div class="album-info">
                            <div class="album-name"><?php echo htmlspecialchars($album['album_name']); ?></div>
                            <div class="album-meta">
                                <span class="photo-count"><?php echo $album['photo_count']; ?> photos</span>
                                <span class="album-date"><?php echo date('M d, Y', strtotime($album['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-albums">
                <div class="no-albums-icon">📸</div>
                <h2>No Albums Yet</h2>
                <p>Start creating your first album to organize your photos!</p>
                <a href="create_album.php" class="create-album-btn">Create First Album</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const trigger = document.getElementById('profile-trigger');
            const menu = document.getElementById('dropdown-menu');

            if (trigger && menu) {
                trigger.addEventListener('click', (event) => {
                    event.stopPropagation();
                    menu.classList.toggle('show');
                });

                document.addEventListener('click', (event) => {
                    if (!menu.contains(event.target) && !trigger.contains(event.target)) {
                        menu.classList.remove('show');
                    }
                });
            }
        });
    </script>
</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($con);
?>