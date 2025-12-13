<?php
session_start();
include '../INCLUDE/backbutton.php';
include '../INCLUDE/connection.php';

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
    
    if (!empty($selected_users)) {
        $success_count = 0;
        $already_shared = 0;
        
        foreach ($selected_users as $share_user_id) {
            $share_user_id = intval($share_user_id);
            
            // Check if already shared
            $check_sql = "SELECT share_id FROM album_shares WHERE album_id = ? AND shared_with_user_id = ?";
            $check_stmt = mysqli_prepare($con, $check_sql);
            mysqli_stmt_bind_param($check_stmt, "ii", $album_id, $share_user_id);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);
            
            if (mysqli_num_rows($check_result) == 0) {
                // Insert share
                $insert_sql = "INSERT INTO album_shares (album_id, owner_id, shared_with_user_id) VALUES (?, ?, ?)";
                $insert_stmt = mysqli_prepare($con, $insert_sql);
                mysqli_stmt_bind_param($insert_stmt, "iii", $album_id, $user_id, $share_user_id);
                
                if (mysqli_stmt_execute($insert_stmt)) {
                    $success_count++;
                }
                mysqli_stmt_close($insert_stmt);
            } else {
                $already_shared++;
            }
            mysqli_stmt_close($check_stmt);
        }
        
        $message = "Album shared with $success_count user(s) successfully!";
        if ($already_shared > 0) {
            $message .= " ($already_shared already had access)";
        }
    } else {
        $message = "Please select at least one user to share with.";
    }
}

// Get all users except current user
$users_sql = "SELECT user_id, name, email FROM user_master WHERE user_id != ? ORDER BY name";
$users_stmt = mysqli_prepare($con, $users_sql);
mysqli_stmt_bind_param($users_stmt, "i", $user_id);
mysqli_stmt_execute($users_stmt);
$users_result = mysqli_stmt_get_result($users_stmt);

// Get currently shared users
$shared_sql = "SELECT u.user_id, u.name, u.email, a.shared_at 
               FROM album_shares a 
               JOIN user_master u ON a.shared_with_user_id = u.user_id 
               WHERE a.album_id = ? AND a.owner_id = ?";
$shared_stmt = mysqli_prepare($con, $shared_sql);
mysqli_stmt_bind_param($shared_stmt, "ii", $album_id, $user_id);
mysqli_stmt_execute($shared_stmt);
$shared_result = mysqli_stmt_get_result($shared_stmt);

$shared_user_ids = [];
while ($row = mysqli_fetch_assoc($shared_result)) {
    $shared_user_ids[] = $row['user_id'];
}
mysqli_data_seek($shared_result, 0); // Reset pointer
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
        }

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
                <a href="view.php">View_album</a>
                <a href="shared.php">Shared_album</a>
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
            <h2 class="section-title">📤 Share with Users</h2>
            
            <form method="POST" id="share-form">
                <?php if (mysqli_num_rows($users_result) > 0): ?>
                    <div class="select-all-container">
                        <label>
                            <input type="checkbox" id="select-all">
                            Select All
                        </label>
                    </div>
                    
                    <div class="users-list">
                        <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                            <?php $is_shared = in_array($user['user_id'], $shared_user_ids); ?>
                            <label class="user-item" <?php echo $is_shared ? 'style="opacity: 0.6;"' : ''; ?>>
                                <input type="checkbox" 
                                       name="selected_users[]" 
                                       value="<?php echo $user['user_id']; ?>"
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
                            🔗 Share Album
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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($shared_user = mysqli_fetch_assoc($shared_result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($shared_user['name']); ?></td>
                                <td><?php echo htmlspecialchars($shared_user['email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($shared_user['shared_at'])); ?></td>
                                <td>
                                    <form method="POST" action="unshare_album.php" style="display: inline;">
                                        <input type="hidden" name="album_id" value="<?php echo $album_id; ?>">
                                        <input type="hidden" name="user_id" value="<?php echo $shared_user['user_id']; ?>">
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
        // Select all functionality
        document.getElementById('select-all')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.user-checkbox:not([disabled])');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });

        // Update select all when individual checkboxes change
        document.querySelectorAll('.user-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const allCheckboxes = document.querySelectorAll('.user-checkbox:not([disabled])');
                const checkedCheckboxes = document.querySelectorAll('.user-checkbox:not([disabled]):checked');
                document.getElementById('select-all').checked = allCheckboxes.length === checkedCheckboxes.length;
            });
        });

        // Profile dropdown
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
mysqli_stmt_close($album_stmt);
mysqli_stmt_close($users_stmt);
mysqli_stmt_close($shared_stmt);
mysqli_close($con);
?>