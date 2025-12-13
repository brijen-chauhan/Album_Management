<?php
// ===============================
// ⚙️ INITIAL SETUP
// ===============================
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("<h3 style='color:red;'>Please log in first.</h3>");
}

if (!isset($_GET['album_id'])) {
    die("<h3 style='color:red;'>Invalid request: Missing album ID.</h3>");
}

$album_id = intval($_GET['album_id']);
$user_id = $_SESSION['user_id'];

// ===============================
// ✅ VERIFY ALBUM OWNERSHIP
// ===============================
$album_stmt = mysqli_prepare($con, "SELECT album_name FROM albums WHERE album_id = ? AND user_id = ?");
mysqli_stmt_bind_param($album_stmt, "ii", $album_id, $user_id);
mysqli_stmt_execute($album_stmt);
$album_result = mysqli_stmt_get_result($album_stmt);

if (mysqli_num_rows($album_result) === 0) {
    die("<h3 style='color:red;'>Album not found or access denied.</h3>");
}

$album_data = mysqli_fetch_assoc($album_result);
mysqli_stmt_close($album_stmt);

// ===============================
// 🗑️ HANDLE PHOTO DELETION
// ===============================
if (isset($_GET['delete_photo'])) {
    $photo_id = intval($_GET['delete_photo']);

    $photo_stmt = mysqli_prepare($con, "SELECT photo_path FROM photos WHERE photo_id = ? AND album_id = ?");
    mysqli_stmt_bind_param($photo_stmt, "ii", $photo_id, $album_id);
    mysqli_stmt_execute($photo_stmt);
    $photo_result = mysqli_stmt_get_result($photo_stmt);

    if ($row = mysqli_fetch_assoc($photo_result)) {
        $file_path = "../" . $row['photo_path'];
        if (file_exists($file_path)) unlink($file_path);

        $del_stmt = mysqli_prepare($con, "DELETE FROM photos WHERE photo_id = ?");
        mysqli_stmt_bind_param($del_stmt, "i", $photo_id);
        mysqli_stmt_execute($del_stmt);
        mysqli_stmt_close($del_stmt);
    }
    mysqli_stmt_close($photo_stmt);

    header("Location: add_photos.php?album_id=$album_id");
    exit();
}

// ===============================
// 📸 HANDLE PHOTO UPLOADS
// ===============================
if (isset($_POST['upload_photos'])) {
    $base_upload_dir = "uploads/";
    $album_dir = "$base_upload_dir/$album_id/";

    // Create folder if not exists
    if (!is_dir($album_dir)) {
        mkdir($album_dir, 0777, true);
    }

    $upload_count = 0;
    $errors = [];

    foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
        if ($_FILES['photos']['error'][$key] !== UPLOAD_ERR_OK) {
            $errors[] = $_FILES['photos']['name'][$key] . " - Upload error.";
            continue;
        }

        $file_name = basename($_FILES['photos']['name'][$key]);
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowed)) {
            $errors[] = "$file_name - Invalid file type.";
            continue;
        }

        if ($_FILES['photos']['size'][$key] > 5 * 1024 * 1024) {
            $errors[] = "$file_name - File too large (>5MB).";
            continue;
        }

        $new_filename = uniqid("img_") . "." . $ext;
        $target_path = $album_dir . $new_filename;
        $db_path = "uploads/$album_id/" . $new_filename;

        if (move_uploaded_file($tmp_name, $target_path)) {
            $stmt = mysqli_prepare($con, "INSERT INTO photos (album_id, photo_path) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "is", $album_id, $db_path);
            if (mysqli_stmt_execute($stmt)) $upload_count++;
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "$file_name - Failed to move uploaded file.";
        }
    }

    $msg = "$upload_count photo(s) uploaded successfully!";
    if ($errors) $msg .= "\\nSome files failed:\\n" . implode("\\n", $errors);

    echo "<script>alert('$msg'); window.location.href='add_photos.php?album_id=$album_id';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Album Photos</title>
<style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:30px; }
    h2 { color:#333;  margin-top:150px; margin-left: 300px;}
    form { background:white;padding: 10px 20px; margin-top: 30px; margin-left: 300px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); width:400px; }
    input[type=file] { margin-top:10px; width:100%; }
    button { background:#007bff; color:white; border:none; padding:10px 15px; border-radius:5px; cursor:pointer; }
    button:hover { background:#0056b3; }
    .gallery {margin-left: 300px; display:flex; flex-wrap:wrap; gap:15px; margin-top:30px; }
    .photo-box { position:relative; width:150px; height:150px; border:1px solid #ccc; border-radius:5px; overflow:hidden; }
    .photo-box img { width:100%; height:100%; object-fit:cover; }
    .delete-btn { position:absolute; top:5px; right:5px; background:red; color:white; font-size:11px; padding:3px 6px; border-radius:3px; text-decoration:none; }
    .delete-btn:hover { background:darkred; }
    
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
        ul {
            display: flex;
            list-style: none;
            gap: 20px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        li a {
            color: black;
            text-decoration: none;
            font-size: 17px;
            transition: color 0.3s;
        }

        li a:hover {
            color: #007bff;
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

.sidebar h1 {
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

.nav-brand {
    display: flex;
    justify-content: left;
    margin-right: 650px;
}

.nav-brand p {
    font-size: 1.4em;
    font-weight: bold;
    margin: 0;
    color: #5cb85c;
    justify-content: flex-start;
    margin-left: 0px;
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

                        <a href="../INCLUDE/logout.php" class="dropdown-item logout-item">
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
        <h1>Menu</h1>
        <ul>
            <li>
                <a href="user_dashboard.php">Dashboard</a>
                <a href="create_album.php">Make Album</a>
                <a href="view.php">View Album</a>
                <a href="shared.php">Shared Album</a>
                <a href="competition.php">Competition</a>
                <a href="announcement.php">announcement</a> 


            </li>
        </ul>
    </div>

<h2>Manage Photos for Album: <u><?php echo htmlspecialchars($album_data['album_name']); ?></u></h2>

<form method="POST" enctype="multipart/form-data">
    <label>Select Photos:</label>
    <input type="file" name="photos[]" multiple required accept="image/*">
    <p style="font-size:12px;color:gray;">Allowed: JPG, JPEG, PNG, GIF, WEBP (Max 5MB each)</p>
    <button type="submit" name="upload_photos">Upload</button>
</form>

<div class="gallery">
<?php
// ===============================
// 🖼️ DISPLAY PHOTOS
// ===============================
$stmt = mysqli_prepare($con, "SELECT photo_id, photo_path FROM photos WHERE album_id = ? ORDER BY uploaded_at DESC");
mysqli_stmt_bind_param($stmt, "i", $album_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo "<p>No photos uploaded yet.</p>";
}

while ($row = mysqli_fetch_assoc($result)) {
    $photo_id = $row['photo_id'];
    $photo_path = "" . htmlspecialchars($row['photo_path']); // display path
    echo "
    <div class='photo-box'>
        <img src='$photo_path' alt='photo'>
        <a class='delete-btn' href='add_photos.php?album_id=$album_id&delete_photo=$photo_id' onclick=\"return confirm('Delete this photo?');\">X</a>
    </div>";
}
mysqli_stmt_close($stmt);
?>
</div>

</body>
</html>

<?php mysqli_close($con); ?>
