<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
include '../INCLUDE/connection.php';
include 'send_mail.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

if (!isset($_GET['album_id'])) {
    header('Location: view.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$album_id = intval($_GET['album_id']);

// Verify album belongs to user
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

// Handle share submission
if (isset($_POST['share_album'])) {
    $selected_users = $_POST['selected_users'] ?? [];
    $expiration_days = intval($_POST['expiration_days'] ?? 7); // Get expiration days from form
    
    if (!empty($selected_users)) {
        $success_count = 0;
        $already_shared = 0;
        
        // Calculate expiration date
        $expiration_date = date('Y-m-d H:i:s', strtotime("+$expiration_days days"));
        
        foreach ($selected_users as $share_user_id) {
            $share_user_id = intval($share_user_id);
            
            // Check if already shared
            $check_sql = "SELECT share_id FROM album_shares WHERE album_id = ? AND shared_with_user_id = ? AND status = 'active'";
            $check_stmt = mysqli_prepare($con, $check_sql);
            mysqli_stmt_bind_param($check_stmt, "ii", $album_id, $share_user_id);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);
            
            if (mysqli_num_rows($check_result) == 0) {
                // Insert share with expiration date and active status
                $insert_sql = "INSERT INTO album_shares (album_id, owner_id, shared_with_user_id, shared_at, expires_at, status) 
                               VALUES (?, ?, ?, NOW(), ?, 'active')";
                $insert_stmt = mysqli_prepare($con, $insert_sql);
                mysqli_stmt_bind_param($insert_stmt, "iiis", $album_id, $user_id, $share_user_id, $expiration_date);
                
               if (mysqli_stmt_execute($insert_stmt)) {
    $success_count++;

    // Fetch receiver email
    $receiver_sql = "SELECT email, name FROM user_master WHERE id = ?";
    $receiver_stmt = mysqli_prepare($con, $receiver_sql);
    mysqli_stmt_bind_param($receiver_stmt, "i", $share_user_id);
    mysqli_stmt_execute($receiver_stmt);
    $receiver_result = mysqli_stmt_get_result($receiver_stmt);
    $receiver = mysqli_fetch_assoc($receiver_result);
    mysqli_stmt_close($receiver_stmt);

    // Sender (logged-in user) info
    $sender_email = $_SESSION['user_email'];
    $sender_name = $_SESSION['name'];

    // Email subject & body
    $subject = "📸 New Album Shared with You!";
    $body = "
        <h2>Hello {$receiver['name']},</h2>
        <p><b>{$sender_name}</b> has shared an album with you: <b>{$album['album_name']}</b>.</p>
        <p>This album link will expire on <b>" . date('M d, Y', strtotime($expiration_date)) . "</b>.</p>
        <p><a href='http://user_dashboard/view_shared_album.php?album_id=$album_id' 
            style='padding:10px 15px;background-color:#667eea;color:white;text-decoration:none;border-radius:5px;'>View Album</a></p>
        <p>Best regards,<br>Thank You For Using This Platform</p>
    ";

    // Send email
    sendMail($sender_email, $sender_name, $receiver['email'], $subject, $body);
}

                mysqli_stmt_close($insert_stmt);
            } else {
                $already_shared++;
            }
            mysqli_stmt_close($check_stmt);
        }
        
        $message = "Album shared with $success_count user(s) successfully for $expiration_days days!";
        if ($already_shared > 0) {
            $message .= " ($already_shared already had access)";
        }
    } else {
        $message = "Please select at least one user to share with.";
    }
}

// Get all users except current user
$users_sql = "SELECT id, name, email FROM user_master WHERE id != ? ORDER BY name";
$users_stmt = mysqli_prepare($con, $users_sql);
mysqli_stmt_bind_param($users_stmt, "i", $user_id);
mysqli_stmt_execute($users_stmt);
$users_result = mysqli_stmt_get_result($users_stmt);

// Get currently shared users (only active shares)
$shared_sql = "SELECT u.id, u.name, u.email, a.shared_at, a.expires_at 
               FROM album_shares a 
               JOIN user_master u ON a.shared_with_user_id = u.id 
               WHERE a.album_id = ? AND a.owner_id = ? AND a.status = 'active'
               ORDER BY a.expires_at DESC";
$shared_stmt = mysqli_prepare($con, $shared_sql);
mysqli_stmt_bind_param($shared_stmt, "ii", $album_id, $user_id);
mysqli_stmt_execute($shared_stmt);
$shared_result = mysqli_stmt_get_result($shared_stmt);

$shared_user_ids = [];
while ($row = mysqli_fetch_assoc($shared_result)) {
    $shared_user_ids[] = $row['id'];
}
mysqli_data_seek($shared_result, 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Album - <?php echo htmlspecialchars($album['album_name']); ?></title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
        .share-container {
            margin-left: 250px;
            padding: 30px;
            margin-top: 80px;
            max-width: 900px;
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

        .share-header p {
            color: #666;
            font-size: 14px;
        }

        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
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
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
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

        .users-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .user-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .user-item:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .user-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 15px;
            cursor: pointer;
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        .user-email {
            font-size: 13px;
            color: #666;
        }

        .shared-badge {
            padding: 5px 12px;
            background: #667eea;
            color: white;
            border-radius: 15px;
            font-size: 12px;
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
        }

        .share-btn:hover {
            transform: scale(1.05);
        }

        .share-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .shared-users-table {
            width: 100%;
            border-collapse: collapse;
        }

        .shared-users-table th,
        .shared-users-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .shared-users-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .unshare-btn {
            padding: 6px 15px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.2s;
        }

        .unshare-btn:hover {
            background: #c82333;
        }

        .no-users {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .select-all-container {
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }Hello

        .select-all-container label {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-weight: 600;
        }

        .select-all-container input {
            width: 20px;
            height: 20px;
            margin-right: 10px;
        }

        .expiration-badge {
            background: #ffc107;
            color: #333;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
        }

        .user-menu-wrappeHellor {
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
                <a href="create_album.php">Make_album</a>
                <a href="view.php">View_album</a>
                <a href="shared.php">Shared_album</a>
                <a href="announcement.php">announcement</a>
            </li>
        </ul>
    </div>

    <div class="share-container">
        <a href="album_photos.php?album_id=<?php echo $album_id; ?>" class="back-link">← Back to Album</a>
        
        <div class="share-header">
            <h1>Share Album</h1>
            <p>Share "<?php echo htmlspecialchars($album['album_name']); ?>" with other users</p>
        </div>

        <?php if (isset($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Share with new users -->
        <div class="share-section">
            <h2 class="section-title">🔤 Share with Users</h2>
            
            <form method="POST" id="share-form">
                <!-- Expiration Days Selection -->
                <div class="expiration-group">
                    <label for="expiration_days">Set Share Expiration Time:</label>
                    <select name="expiration_days" id="expiration_days" required>
                        <option value="1">1 Day</option>
                        <option value="3">3 Days</option>
                        <option value="7" selected>7 Days (Default)</option>
                        <option value="14">14 Days</option>
                        <option value="30">30 Days</option>
                        <option value="90">90 Days</option>
                    </select>
                </div>

                <?php if (mysqli_num_rows($users_result) > 0): ?>
                    <div class="select-all-container">
                        <label>
                            <input type="checkbox" id="select-all">
                            Select All
                        </label>
                    </div>
                    
                    <div class="users-list">
                        <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                            <?php $is_shared = in_array($user['id'], $shared_user_ids); ?>
                            <label class="user-item" <?php echo $is_shared ? 'style="opacity: 0.6;"' : ''; ?>>
                                <input type="checkbox" 
                                       name="selected_users[]" 
                                       value="<?php echo $user['id']; ?>"
                                       class="user-checkbox"
                                       <?php echo $is_shared ? 'disabled' : ''; ?>>
                                <div class="user-info">
                                    <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                                    <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                </div>
                                <?php if ($is_shared): ?>
                                    <span class="shared-badge">Already Shared</span>
                                <?php endif; ?>
                            </label>
                        <?php endwhile; ?>
                    </div>
                    
                    <div style="margin-top: 20px; text-align: center;">
                        <button type="submit" name="share_album" class="share-btn">
                            📤 Share Album
                        </button>
                    </div>
                <?php else: ?>
                    <div class="no-users">
                        <p>No other users available to share with.</p>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <!-- Currently shared with -->
        <?php if (mysqli_num_rows($shared_result) > 0): ?>
            <div class="share-section">
                <h2 class="section-title">👥 Currently Shared With</h2>
                
                <table class="shared-users-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Shared On</th>
                            <th>Expires On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($shared_user = mysqli_fetch_assoc($shared_result)): ?>
                            <?php $expires_on = strtotime($shared_user['expires_at']); ?>
                            <tr>
                                <td><?php echo htmlspecialchars($shared_user['name']); ?></td>
                                <td><?php echo htmlspecialchars($shared_user['email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($shared_user['shared_at'])); ?></td>
                                <td>
                                    <?php echo date('M d, Y', $expires_on); ?>
                                    <?php if ($expires_on < time()): ?>
                                        <span class="expiration-badge">EXPIRED</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" action="unshare_album.php" style="display: inline;">
                                        <input type="hidden" name="album_id" value="<?php echo $album_id; ?>">
                                        <input type="hidden" name="id" value="<?php echo $shared_user['id']; ?>">
                                        <button type="submit" class="unshare-btn" 
                                                onclick="return confirm('Remove access for this user?')">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.getElementById('select-all')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.user-checkbox:not([disabled])');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });

        document.querySelectorAll('.user-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const allCheckboxes = document.querySelectorAll('.user-checkbox:not([disabled])');
                const checkedCheckboxes = document.querySelectorAll('.user-checkbox:not([disabled]):checked');
                document.getElementById('select-all').checked = allCheckboxes.length === checkedCheckboxes.length;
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
mysqli_stmt_close($users_stmt);
mysqli_stmt_close($shared_stmt);
mysqli_close($con);
?>