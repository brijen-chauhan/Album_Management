<?php
include '../INCLUDE/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Handle album creation
if (isset($_POST['create_album'])) {
    $album_name = trim($_POST['album_name']);
    
    // Validate album name
    if (empty($album_name)) {
        $message = "Album name cannot be empty!";
        $message_type = "error";
    } elseif (strlen($album_name) > 100) {
        $message = "Album name is too long (max 100 characters)!";
        $message_type = "error";
    } else {
        // Check if album name already exists for this user
        $check_sql = "SELECT album_id FROM albums WHERE user_id = ? AND album_name = ?";
        $check_stmt = mysqli_prepare($con, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "is", $user_id, $album_name);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);
        
        if (mysqli_num_rows($check_result) > 0) {
            $message = "An album with this name already exists!";
            $message_type = "error";
        } else {
            // Insert new album using prepared statement
            $insert_sql = "INSERT INTO albums (user_id, album_name) VALUES (?, ?)";
            $insert_stmt = mysqli_prepare($con, $insert_sql);
            mysqli_stmt_bind_param($insert_stmt, "is", $user_id, $album_name);
            
            if (mysqli_stmt_execute($insert_stmt)) {
                $album_id = mysqli_insert_id($con);
                
                // Create uploads directory if it doesn't exist
                if (!is_dir('../uploads')) {
                    mkdir('../uploads', 0777, true);
                }
                
                // Create album-specific directory
                $album_dir = "uploads/" . $album_id;
                if (!is_dir($album_dir)) {
                    mkdir($album_dir, 0777, true);
                }
                
                $message = "Album created successfully!";
                $message_type = "success";
            } else {
                $message = "Error creating album. Please try again.";
                $message_type = "error";
            }
            mysqli_stmt_close($insert_stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}

// Handle album deletion
if (isset($_GET['delete_album'])) {
    $delete_album_id = intval($_GET['delete_album']);
    
    // Verify album belongs to user
    $verify_sql = "SELECT album_id FROM albums WHERE album_id = ? AND user_id = ?";
    $verify_stmt = mysqli_prepare($con, $verify_sql);
    mysqli_stmt_bind_param($verify_stmt, "ii", $delete_album_id, $user_id);
    mysqli_stmt_execute($verify_stmt);
    $verify_result = mysqli_stmt_get_result($verify_stmt);
    
    if (mysqli_num_rows($verify_result) > 0) {
        // Delete all photos in the album
        $delete_photos_sql = "DELETE FROM photos WHERE album_id = ?";
        $delete_photos_stmt = mysqli_prepare($con, $delete_photos_sql);
        mysqli_stmt_bind_param($delete_photos_stmt, "i", $delete_album_id);
        mysqli_stmt_execute($delete_photos_stmt);
        mysqli_stmt_close($delete_photos_stmt);
        
        // Delete album shares
        $delete_shares_sql = "DELETE FROM album_shares WHERE album_id = ?";
        $delete_shares_stmt = mysqli_prepare($con, $delete_shares_sql);
        mysqli_stmt_bind_param($delete_shares_stmt, "i", $delete_album_id);
        mysqli_stmt_execute($delete_shares_stmt);
        mysqli_stmt_close($delete_shares_stmt);
        
        // Delete album
        $delete_album_sql = "DELETE FROM albums WHERE album_id = ?";
        $delete_album_stmt = mysqli_prepare($con, $delete_album_sql);
        mysqli_stmt_bind_param($delete_album_stmt, "i", $delete_album_id);
        mysqli_stmt_execute($delete_album_stmt);
        mysqli_stmt_close($delete_album_stmt);
        
        // Delete physical folder
        $album_dir = "uploads/" . $delete_album_id;
        if (is_dir($album_dir)) {
            $files = glob($album_dir . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            rmdir($album_dir);
        }
        
        $message = "Album deleted successfully!";
        $message_type = "success";
    }
    mysqli_stmt_close($verify_stmt);
    
    header("Location: create_album.php");
    exit();
}

// Fetch user albums using prepared statement
$albums_sql = "SELECT a.album_id, a.album_name, a.created_at, 
               COUNT(p.photo_id) as photo_count,
               (SELECT photo_path FROM photos WHERE album_id = a.album_id LIMIT 1) as cover_photo
               FROM albums a 
               LEFT JOIN photos p ON a.album_id = p.album_id 
               WHERE a.user_id = ? 
               GROUP BY a.album_id 
               ORDER BY a.created_at DESC";
$albums_stmt = mysqli_prepare($con, $albums_sql);
mysqli_stmt_bind_param($albums_stmt, "i", $user_id);
mysqli_stmt_execute($albums_stmt);
$albums_result = mysqli_stmt_get_result($albums_stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Album</title>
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
        .create-container {
            margin-left: 250px;
            padding: 30px;
            margin-top: 80px;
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
        
        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .create-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            max-width: 600px;
        }

        .create-section h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        .create-btn {
            padding: 14px 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .create-btn:hover {
            transform: scale(1.05);
        }

        .albums-section {
            margin-top: 40px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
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
        }

        .album-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .album-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .album-cover {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .album-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .album-cover .no-photo {
            font-size: 50px;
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
            color: #666;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .photo-count::before {
            content: "📷 ";
        }

        .album-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .album-actions a,
        .album-actions button {
            flex: 1;
            min-width: 80px;
            padding: 8px 12px;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-view {
            background: #667eea;
            color: white;
        }

        .btn-view:hover {
            background: #5568d3;
        }

        .btn-add {
            background: #11998e;
            color: white;
        }

        .btn-add:hover {
            background: #0e8278;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background: #c82333;
        }

        .no-albums {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .no-albums-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .no-albums h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #555;
        }

        .no-albums p {
            color: #777;
        }

        @media (max-width: 768px) {
            .create-container {
                margin-left: 0;
                padding: 20px;
                margin-top: 70px;
            }

            .albums-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }

            .create-section {
                max-width: 100%;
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
                <a href="view.php">View Album</a>
                <a href="shared.php">Shared Album</a>
                <a href="competition.php">Competition</a>
                <a href="announcement.php">announcement</a>
            </li>
        </ul>
    </div>

    <div class="create-container">
        <div class="page-header">
            <h1>Create New Album</h1>
            <p>Organize your photos into beautiful albums</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="create-section">
            <h2>📁 New Album</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="album_name">Album Name</label>
                    <input type="text" 
                           id="album_name"
                           name="album_name" 
                           maxlength="100" 
                           required 
                           placeholder="e.g., Summer Vacation 2025"
                           autocomplete="off">
                    <p class="form-hint">Maximum 100 characters</p>
                </div>
                <button type="submit" name="create_album" class="create-btn">
                    Create Album
                </button>
            </form>
        </div>

        <div class="albums-section">
            <div class="section-header">
                <h2>My Albums</h2>
                <span class="count"><?php echo mysqli_num_rows($albums_result); ?></span>
            </div>

            <?php if (mysqli_num_rows($albums_result) > 0): ?>
                <div class="albums-grid">
                    <?php while ($album = mysqli_fetch_assoc($albums_result)): ?>
                        <div class="album-card">
                            <div class="album-cover" onclick="window.location.href='album_photos.php?album_id=<?php echo $album['album_id']; ?>'">
                                <?php if ($album['cover_photo']): ?>
                                    <img src="<?php echo htmlspecialchars($root.$album['cover_photo']); ?>" alt="Album Cover">
                                <?php else: ?>
                                    <div class="no-photo">📁</div>
                                <?php endif; ?>
                            </div>
                            <div class="album-info">
                                <div class="album-name"><?php echo htmlspecialchars($album['album_name']); ?></div>
                                <div class="album-meta">
                                    <span class="photo-count"><?php echo intval($album['photo_count']); ?> photos</span>
                                    <span><?php echo date('M d, Y', strtotime($album['created_at'])); ?></span>
                                </div>
                                <div class="album-actions">
                
                                    <a href="add_photos.php?album_id=<?php echo $album['album_id']; ?>" class="btn-add">Add Photos</a>
                                    <a href="create_album.php?delete_album=<?php echo $album['album_id']; ?>" 
                                       class="btn-delete"
                                       onclick="return confirm('Delete this album and all its photos?');">Delete</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-albums">
                    <div class="no-albums-icon">📁</div>
                    <h3>No Albums Yet</h3>
                    <p>Create your first album above to get started!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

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
</body>
</html>

<?php
mysqli_stmt_close($albums_stmt);
mysqli_close($con);
?>