<?php
include '../INCLUDE/connection.php';
session_start();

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
    $duration = $_POST['duration'] ?? '3'; // default 3 days
    $custom_date = $_POST['custom_date'] ?? '';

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
                // Determine expiry date
                if ($duration === 'custom' && !empty($custom_date)) {
                    $expires_at = date('Y-m-d H:i:s', strtotime($custom_date . ' 23:59:59'));
                } else {
                    $expires_at = date('Y-m-d H:i:s', strtotime("+$duration days"));
                }

                // Insert share
                $insert_sql = "INSERT INTO album_shares (album_id, owner_id, shared_with_user_id, expires_at) VALUES (?, ?, ?, ?)";
                $insert_stmt = mysqli_prepare($con, $insert_sql);
                mysqli_stmt_bind_param($insert_stmt, "iiis", $album_id, $user_id, $share_user_id, $expires_at);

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

// Fetch all users except the current user
$users_sql = "SELECT id, name, email FROM user_master WHERE id != ? ORDER BY name";
$users_stmt = mysqli_prepare($con, $users_sql);
mysqli_stmt_bind_param($users_stmt, "i", $user_id);
mysqli_stmt_execute($users_stmt);
$users_result = mysqli_stmt_get_result($users_stmt);

// Get shared users list
$shared_sql = "SELECT u.id, u.name, u.email, a.shared_at, a.expires_at 
               FROM album_shares a 
               JOIN user_master u ON a.shared_with_user_id = u.id 
               WHERE a.album_id = ? AND a.owner_id = ? AND a.status = 'active'";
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
    <title>Share Album - <?php echo htmlspecialchars($album['album_name']); ?></title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f9fafb; }
        .share-container { margin-left: 250px; padding: 30px; margin-top: 80px; max-width: 900px; }
        .share-section { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .section-title { font-size: 18px; font-weight: 600; color: #333; margin-bottom: 20px; }
        .share-btn { padding: 12px 25px; background: #667eea; color: white; border: none; border-radius: 25px; font-size: 16px; cursor: pointer; }
        .share-btn:hover { background: #5a67d8; }
        .user-item { display: flex; align-items: center; border: 1px solid #ddd; border-radius: 8px; padding: 10px; margin-bottom: 10px; }
        .shared-badge { background: #667eea; color: white; border-radius: 10px; padding: 3px 10px; font-size: 12px; margin-left: auto; }
        .unshare-btn { padding: 5px 12px; background: #dc3545; color: white; border: none; border-radius: 6px; cursor: pointer; }
        .unshare-btn:hover { background: #c82333; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; text-align: left; }
    </style>
</head>
<body>
<div class="share-container">
    <h1>Share Album: <?php echo htmlspecialchars($album['album_name']); ?></h1>

    <?php if (isset($message)): ?>
        <p style="background: #e0ffe0; padding: 10px; border-radius: 6px;"><?php echo $message; ?></p>
    <?php endif; ?>

    <div class="share-section">
        <h2 class="section-title">Share With Users</h2>
        <form method="POST">
            <label>Access Duration:</label>
            <select name="duration" id="duration" required>
                <option value="1">1 Day</option>
                <option value="3" selected>3 Days</option>
                <option value="7">7 Days</option>
                <option value="custom">Custom Date</option>
            </select>

            <input type="date" name="custom_date" id="custom_date" style="display:none; margin-left:10px;">

            <div style="margin-top: 20px;">
                <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                    <?php $is_shared = in_array($user['id'], $shared_user_ids); ?>
                    <label class="user-item" <?php echo $is_shared ? 'style="opacity:0.6;"' : ''; ?>>
                        <input type="checkbox" name="selected_users[]" value="<?php echo $user['id']; ?>" <?php echo $is_shared ? 'disabled' : ''; ?>>
                        <span><?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['email']); ?>)</span>
                        <?php if ($is_shared): ?><span class="shared-badge">Already Shared</span><?php endif; ?>
                    </label>
                <?php endwhile; ?>
            </div>

            <button type="submit" name="share_album" class="share-btn">Share Album</button>
        </form>
    </div>

    <?php if (mysqli_num_rows($shared_result) > 0): ?>
        <div class="share-section">
            <h2 class="section-title">Currently Shared With</h2>
            <table>
                <tr><th>Name</th><th>Email</th><th>Shared On</th><th>Expires On</th><th>Action</th></tr>
                <?php while ($shared_user = mysqli_fetch_assoc($shared_result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($shared_user['name']); ?></td>
                        <td><?php echo htmlspecialchars($shared_user['email']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($shared_user['shared_at'])); ?></td>
                        <td><?php echo date('M d, Y', strtotime($shared_user['expires_at'])); ?></td>
                        <td>
                            <form method="POST" action="unshare_album.php" style="display:inline;">
                                <input type="hidden" name="album_id" value="<?php echo $album_id; ?>">
                                <input type="hidden" name="id" value="<?php echo $shared_user['id']; ?>">
                                <button type="submit" class="unshare-btn">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('duration').addEventListener('change', function() {
    const customDateInput = document.getElementById('custom_date');
    customDateInput.style.display = this.value === 'custom' ? 'inline-block' : 'none';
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
