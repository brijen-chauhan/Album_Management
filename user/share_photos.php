<?php
include '../INCLUDE/connection.php';
include 'send_mail.php';
if (!isset($_SESSION['user_id']) || !isset($_GET['album_id'])) {
    header('Location: view.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$album_id = intval($_GET['album_id']);

$album_sql = "SELECT album_name FROM albums WHERE album_id = ? AND user_id = ?";
$album_stmt = mysqli_prepare($con, $album_sql);
mysqli_stmt_bind_param($album_stmt, "ii", $album_id, $user_id);
mysqli_stmt_execute($album_stmt);
$album_result = mysqli_stmt_get_result($album_stmt);

if (mysqli_num_rows($album_result) == 0) {
    header('Location: view.php');
    exit();
}

$album = mysqli_fetch_assoc($album_result);

if (isset($_POST['share_photos'])) {
    $selected_photos = $_POST['selected_photos'] ?? [];
    $selected_users = $_POST['selected_users'] ?? [];
    $expiration_days = intval($_POST['expiration_days'] ?? 7); // Get expiration days from form
    
    if (!empty($selected_photos) && !empty($selected_users)) {
        $success_count = 0;
        
        // Calculate expiration date
        $expiration_date = date('Y-m-d H:i:s', strtotime("+$expiration_days days"));
        
        foreach ($selected_users as $share_user_id) {
            foreach ($selected_photos as $photo_id) {
                $share_user_id = intval($share_user_id);
                $photo_id = intval($photo_id);
                
                $check_sql = "SELECT share_id FROM photo_shares WHERE photo_id = ? AND shared_with_user_id = ? AND status = 'active'";
                $check_stmt = mysqli_prepare($con, $check_sql);
                mysqli_stmt_bind_param($check_stmt, "ii", $photo_id, $share_user_id);
                mysqli_stmt_execute($check_stmt);
                $check_result = mysqli_stmt_get_result($check_stmt);
                
                if (mysqli_num_rows($check_result) == 0) {
                    // Generate unique share token
                    $share_token = bin2hex(random_bytes(16));
                    
                    $insert_sql = "INSERT INTO photo_shares (photo_id, album_id, owner_id, shared_with_user_id, shared_at, share_token, expires_at, status) 
                                   VALUES (?, ?, ?, ?, NOW(), ?, ?, 'active')";
                    $insert_stmt = mysqli_prepare($con, $insert_sql);
                    mysqli_stmt_bind_param($insert_stmt, "iiiiss", $photo_id, $album_id, $user_id, $share_user_id, $share_token, $expiration_date);
                    
                    if (mysqli_stmt_execute($insert_stmt)) {
                        $success_count++;
                    }
                    mysqli_stmt_close($insert_stmt);
                }
                mysqli_stmt_close($check_stmt);
            }
        }
        
        $message = "$success_count photo(s) shared successfully for $expiration_days days!";
    } else {
        $message = "Please select photos and users to share with.";
    }
}

$photos_sql = "SELECT photo_id, photo_path, uploaded_at FROM photos WHERE album_id = ? ORDER BY uploaded_at DESC";
$photos_stmt = mysqli_prepare($con, $photos_sql);
mysqli_stmt_bind_param($photos_stmt, "i", $album_id);
mysqli_stmt_execute($photos_stmt);
$photos_result = mysqli_stmt_get_result($photos_stmt);

$users_sql = "SELECT id, name, email FROM user_master WHERE id != ? ORDER BY name";
$users_stmt = mysqli_prepare($con, $users_sql);
mysqli_stmt_bind_param($users_stmt, "i", $user_id);
mysqli_stmt_execute($users_stmt);
$users_result = mysqli_stmt_get_result($users_stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Photos - <?php echo htmlspecialchars($album['album_name']); ?></title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
        .share-container {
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

        .share-header {
            margin-bottom: 30px;
        }

        .share-header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
        }

        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #d4edda;
            color: #155724;
        }

        .share-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        .expiration-group {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9ff;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .expiration-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .expiration-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .photos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .photo-select-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .photo-select-item:hover {
            transform: scale(1.05);
        }

        .photo-select-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-select-item input[type="checkbox"] {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 24px;
            height: 24px;
            cursor: pointer;
            z-index: 10;
        }

        .photo-select-item.selected {
            border: 3px solid #667eea;
        }

        .photo-select-item.selected::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(102, 126, 234, 0.3);
        }

        .users-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .user-card {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .user-card:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .user-card.selected {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .user-card label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .user-card input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 15px;
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            color: #333;
        }

        .user-email {
            font-size: 13px;
            color: #666;
        }

        .share-btn {
            padding: 14px 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
            display: block;
            margin: 30px auto 0;
        }

        .share-btn:hover {
            transform: scale(1.05);
        }

        .selection-summary {
            padding: 15px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
            font-weight: 600;
            color: #667eea;
        }

        .select-all-btn {
            padding: 8px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .deselect-all-btn {
            padding: 8px 20px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 15px;
            margin-left: 10px;
            font-size: 14px;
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
            .share-container {
                margin-left: 0;
                padding: 20px;
            }

            .photos-grid {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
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
      
echo "Hellow.. " . $_SESSION['name'];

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
                <a href="create_album.php">Make_album</a>
                <a href="view.php">View_album</a>
                <a href="shared.php">Shared_album</a>
            </li>
        </ul>
    </div>

    <div class="share-container">
        <a href="album_photos.php?album_id=<?php echo $album_id; ?>" class="back-link">← Back to Album</a>
        
        <div class="share-header">
            <h1>Share Selected Photos</h1>
            <p>From "<?php echo htmlspecialchars($album['album_name']); ?>"</p>
        </div>

        <?php if (isset($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" id="share-form">
            <div class="share-section">
                <h2 class="section-title">⏱️ Expiration Time</h2>
                <div class="expiration-group">
                    <label for="expiration_days">Set Photo Share Expiration Time:</label>
                    <select name="expiration_days" id="expiration_days" required>
                        <option value="1">1 Day</option>
                        <option value="3">3 Days</option>
                        <option value="7" selected>7 Days (Default)</option>
                        <option value="14">14 Days</option>
                        <option value="30">30 Days</option>
                        <option value="90">90 Days</option>
                    </select>
                </div>
            </div>

            <div class="share-section">
                <h2 class="section-title">📸 Step 1: Select Photos to Share</h2>
                <div>
                    <button type="button" class="select-all-btn" onclick="selectAllPhotos()">Select All Photos</button>
                    <button type="button" class="deselect-all-btn" onclick="deselectAllPhotos()">Deselect All</button>
                </div>
                
                <?php if (mysqli_num_rows($photos_result) > 0): ?>
                    <div class="photos-grid">
                        <?php while ($photo = mysqli_fetch_assoc($photos_result)): ?>
                            <div class="photo-select-item" onclick="togglePhoto(<?php echo $photo['photo_id']; ?>)">
                                <input type="checkbox" 
                                       name="selected_photos[]" 
                                       value="<?php echo $photo['photo_id']; ?>"
                                       id="photo-<?php echo $photo['photo_id']; ?>"
                                       onclick="event.stopPropagation();">
                                <img src="<?php echo htmlspecialchars($root.$photo['photo_path']); ?>" alt="Photo">
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: #999;">No photos in this album</p>
                <?php endif; ?>
            </div>

            <div class="share-section">
                <h2 class="section-title">👥 Step 2: Select Users to Share With</h2>
                <div>
                    <button type="button" class="select-all-btn" onclick="selectAllUsers()">Select All Users</button>
                    <button type="button" class="deselect-all-btn" onclick="deselectAllUsers()">Deselect All</button>
                </div>
                
                <?php if (mysqli_num_rows($users_result) > 0): ?>
                    <div class="users-list">
                        <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                            <div class="user-card" onclick="toggleUser(<?php echo $user['id']; ?>)">
                                <label>
                                    <input type="checkbox" 
                                           name="selected_users[]" 
                                           value="<?php echo $user['id']; ?>"
                                           id="user-<?php echo $user['id']; ?>"
                                           onclick="event.stopPropagation();">
                                    <div class="user-info">
                                        <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                                        <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                    </div>
                                </label>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: #999;">No other users available</p>
                <?php endif; ?>
            </div>

            <div class="selection-summary" id="summary">
                Selected: <span id="photo-count">0</span> photos • <span id="user-count">0</span> users
            </div>

            <button type="submit" name="share_photos" class="share-btn">
                📤 Share Selected Photos
            </button>
        </form>
    </div>

    <script>
        function togglePhoto(photoId) {
            const checkbox = document.getElementById('photo-' + photoId);
            checkbox.checked = !checkbox.checked;
            updatePhotoSelection(photoId);
            updateSummary();
        }

        function toggleUser(userId) {
            const checkbox = document.getElementById('user-' + userId);
            checkbox.checked = !checkbox.checked;
            updateUserSelection(userId);
            updateSummary();
        }

        function updatePhotoSelection(photoId) {
            const item = document.getElementById('photo-' + photoId).closest('.photo-select-item');
            const checkbox = document.getElementById('photo-' + photoId);
            if (checkbox.checked) {
                item.classList.add('selected');
            } else {
                item.classList.remove('selected');
            }
        }

        function updateUserSelection(userId) {
            const card = document.getElementById('user-' + userId).closest('.user-card');
            const checkbox = document.getElementById('user-' + userId);
            if (checkbox.checked) {
                card.classList.add('selected');
            } else {
                card.classList.remove('selected');
            }
        }

        function updateSummary() {
            const photoCount = document.querySelectorAll('input[name="selected_photos[]"]:checked').length;
            const userCount = document.querySelectorAll('input[name="selected_users[]"]:checked').length;
            document.getElementById('photo-count').textContent = photoCount;
            document.getElementById('user-count').textContent = userCount;
        }

        function selectAllPhotos() {
            document.querySelectorAll('input[name="selected_photos[]"]').forEach(cb => {
                cb.checked = true;
                updatePhotoSelection(cb.value);
            });
            updateSummary();
        }

        function deselectAllPhotos() {
            document.querySelectorAll('input[name="selected_photos[]"]').forEach(cb => {
                cb.checked = false;
                updatePhotoSelection(cb.value);
            });
            updateSummary();
        }

        function selectAllUsers() {
            document.querySelectorAll('input[name="selected_users[]"]').forEach(cb => {
                cb.checked = true;
                updateUserSelection(cb.value);
            });
            updateSummary();
        }

        function deselectAllUsers() {
            document.querySelectorAll('input[name="selected_users[]"]').forEach(cb => {
                cb.checked = false;
                updateUserSelection(cb.value);
            });
            updateSummary();
        }

        document.querySelectorAll('input[name="selected_photos[]"]').forEach(cb => {
            cb.addEventListener('change', () => {
                updatePhotoSelection(cb.value);
                updateSummary();
            });
        });

        document.querySelectorAll('input[name="selected_users[]"]').forEach(cb => {
            cb.addEventListener('change', () => {
                updateUserSelection(cb.value);
                updateSummary();
            });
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
mysqli_stmt_close($album_stmt);
mysqli_stmt_close($photos_stmt);
mysqli_stmt_close($users_stmt);
mysqli_close($con);
?>