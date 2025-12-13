<?php
include '../INCLUDE/connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user’s albums
$albums_sql = "SELECT a.album_id, a.album_name, 
               (SELECT photo_path FROM photos WHERE album_id = a.album_id LIMIT 1) AS cover_photo 
               FROM albums a WHERE a.user_id = ?";
$stmt = $con->prepare($albums_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$albums = $stmt->get_result();

// Fetch all users except current
$users_sql = "SELECT id, name, email FROM user_master WHERE id != ? ORDER BY name";
$stmt2 = $con->prepare($users_sql);
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$users = $stmt2->get_result();

// Handle share
if (isset($_POST['share_albums'])) {
    $selected_albums = $_POST['selected_albums'] ?? [];
    $selected_users = $_POST['selected_users'] ?? [];
    $duration = $_POST['duration'] ?? '3';
    $custom_date = $_POST['custom_date'] ?? '';

    if ($selected_albums && $selected_users) {
        foreach ($selected_albums as $album_id) {
            foreach ($selected_users as $shared_with_user_id) {
                $check = $con->prepare("SELECT share_id FROM album_shares WHERE album_id=? AND shared_with_user_id=? AND status='active'");
                $check->bind_param("ii", $album_id, $shared_with_user_id);
                $check->execute();
                $res = $check->get_result();

                if ($res->num_rows == 0) {
                    $expires_at = ($duration === 'custom' && !empty($custom_date))
                        ? date('Y-m-d H:i:s', strtotime($custom_date . ' 23:59:59'))
                        : date('Y-m-d H:i:s', strtotime("+$duration days"));

                    $insert = $con->prepare("INSERT INTO album_shares (album_id, owner_id, shared_with_user_id, expires_at) VALUES (?,?,?,?)");
                    $insert->bind_param("iiis", $album_id, $user_id, $shared_with_user_id, $expires_at);
                    $insert->execute();
                }
            }
        }
        $message = "Album(s) shared successfully.";
    } else {
        $message = "Please select albums and users.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Share Album</title>
    <link rel="stylesheet" href="users_dashbord.css">
    <style>
        body { background: #f9fafb; font-family: Arial, sans-serif; }
        .container { margin-left: 250px; margin-top: 80px; padding: 20px; max-width: 1000px; }
        .section { background: #fff; border-radius: 10px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { font-size: 18px; font-weight: 600; margin-bottom: 20px; }
        .albums, .users { display: flex; flex-wrap: wrap; gap: 20px; }
        .album-item, .user-item { border: 1px solid #ddd; border-radius: 10px; padding: 10px; text-align: center; width: 150px; position: relative; background: #fafafa; cursor: pointer; }
        .album-item img { width: 100%; height: 120px; object-fit: cover; border-radius: 8px; }
        input[type="checkbox"] { position: absolute; top: 10px; left: 10px; width: 18px; height: 18px; }
        .btn { padding: 8px 18px; border: none; border-radius: 6px; cursor: pointer; }
        .btn-primary { background: #667eea; color: #fff; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn:hover { opacity: 0.9; }
        .top-buttons { margin-bottom: 15px; }
        .message { background: #e0ffe0; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
        select, input[type="date"] { padding: 6px; border-radius: 6px; border: 1px solid #ccc; margin-left: 8px; }
        .share-btn { display: block; margin: 0 auto; background: #667eea; color: white; border: none; border-radius: 25px; padding: 12px 30px; font-size: 16px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <h1>Share Your Albums</h1>
    <?php if (!empty($message)): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="section">
            <h2>📸 Step 1: Select Albums to Share</h2>
            <div class="top-buttons">
                <button type="button" class="btn btn-primary" onclick="selectAll('album')">Select All Albums</button>
                <button type="button" class="btn btn-secondary" onclick="deselectAll('album')">Deselect All</button>
            </div>
            <div class="albums">
                <?php while ($album = $albums->fetch_assoc()): ?>
                    <label class="album-item">
                        <input type="checkbox" name="selected_albums[]" value="<?php echo $album['album_id']; ?>">
                        <img src="<?php echo !empty($album['cover_photo']) ? '../uploads/' . $album['cover_photo'] : '../images/default_cover.png'; ?>" alt="Album Cover">
                        <div><?php echo htmlspecialchars($album['album_name']); ?></div>
                    </label>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="section">
            <h2>👥 Step 2: Select Users to Share With</h2>
            <div class="top-buttons">
                <button type="button" class="btn btn-primary" onclick="selectAll('user')">Select All Users</button>
                <button type="button" class="btn btn-secondary" onclick="deselectAll('user')">Deselect All</button>
            </div>
            <div class="users">
                <?php while ($user = $users->fetch_assoc()): ?>
                    <label class="user-item">
                        <input type="checkbox" name="selected_users[]" value="<?php echo $user['id']; ?>">
                        <div><strong><?php echo htmlspecialchars($user['name']); ?></strong></div>
                        <small><?php echo htmlspecialchars($user['email']); ?></small>
                    </label>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="section">
            <h2>⏰ Step 3: Select Duration</h2>
            <select name="duration" id="duration">
                <option value="1">1 Day</option>
                <option value="3" selected>3 Days</option>
                <option value="7">7 Days</option>
                <option value="custom">Custom Date</option>
            </select>
            <input type="date" name="custom_date" id="custom_date" style="display:none;">
        </div>

        <button type="submit" name="share_albums" class="share-btn">Share Album(s)</button>
    </form>
</div>

<script>
function selectAll(type) {
    document.querySelectorAll('input[name="selected_' + type + 's[]"]').forEach(cb => cb.checked = true);
}
function deselectAll(type) {
    document.querySelectorAll('input[name="selected_' + type + 's[]"]').forEach(cb => cb.checked = false);
}
document.getElementById('duration').addEventListener('change', function() {
    document.getElementById('custom_date').style.display = this.value === 'custom' ? 'inline-block' : 'none';
});
</script>
</body>
</html>
