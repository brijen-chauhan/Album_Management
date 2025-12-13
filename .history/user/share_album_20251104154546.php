<?php
include '../INCLUDE/connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's albums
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
        body { background: #f9fafb; font-family: Arial, sans-serif; margin: 0; }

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
        .nav-brand p { font-size: 20px; font-weight: bold; color: #16a34a; }
        nav ul { list-style: none; display: flex; gap: 20px; align-items: center; margin: 0; }
        nav ul li a { text-decoration: none; color: #000; font-weight: 500; }

        /* Sidebar */
        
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

.sidebar h2 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 22px;
  border-bottom: 1px solid rgba(255,255,255,0.2);
  padding-bottom: 10px;
}


.sidebar ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.sidebar ul li {
  margin: 10px 0;
   display: flex;
  flex-direction: column;
}

.sidebar ul li a {
  color: black;
  text-decoration: none;
  padding: 12px 20px;
 
  transition: 0.3s;
  font-size: 16px;

}

.sidebar ul li a:hover {
  background-color: #1abc9c;
  border-radius: 4px;
}

        /* Page Container */
        .container { margin-left: 260px; margin-top: 100px; padding: 20px; max-width: 1000px; }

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

        /* Dropdown */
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

<!-- Navbar -->
<nav>
    <div class="nav-brand"><p>Album Management</p></div>
    <ul>
        <li><a href="user_dashboard.php">Dashboard</a></li>
        <li><a href="create_album.php">Create</a></li>
        <li><a href="view_album.php">My Albums</a></li>
        <li><a href="shared_album.php">Shared</a></li>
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
                    <a href="ajax/update.php" class="dropdown-item">Update Profile</a>
                    <div class="dropdown-divider"></div>
                    <a href="../home.php" class="dropdown-item logout-item">Logout</a>
                </div>
            </div>
        </li>
    </ul>
</nav>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Menu</h2>
    <ul>
        <li>
            <a href="user_dashboard.php">Dashboard</a>
            <a href="create_album.php">Make Album</a>
            <a href="view_album.php">View Album</a>
            <a href="share_album.php">Share Album</a>
            <a href="view_shared_album.php">Shared Albums</a>
        </li>
    </ul>
</div>

<!-- Page Content -->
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
                        <img src="<?php echo !empty($album['cover_photo']) ? $root. $album['cover_photo'] : '../images/default_cover.png'; ?>" alt="Album Cover">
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

const userMenu = document.getElementById('userMenu');
const dropdownMenu = document.getElementById('dropdownMenu');
userMenu.addEventListener('click', e => {
    e.stopPropagation();
    dropdownMenu.classList.toggle('show');
});
document.addEventListener('click', () => dropdownMenu.classList.remove('show'));
</script>
</body>
</html>
