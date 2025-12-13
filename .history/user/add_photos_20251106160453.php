<?php
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}

if (!isset($_GET['album_id'])) {
    die("Invalid request.");
}

$album_id = intval($_GET['album_id']);
$user_id = $_SESSION['user_id'];

// Verify album belongs to the logged-in user using prepared statement
$album_sql = "SELECT * FROM albums WHERE album_id = ? AND user_id = ?";
$album_stmt = mysqli_prepare($con, $album_sql);
mysqli_stmt_bind_param($album_stmt, "ii", $album_id, $user_id);
mysqli_stmt_execute($album_stmt);
$album_result = mysqli_stmt_get_result($album_stmt);

if (mysqli_num_rows($album_result) == 0) {
    die("Album not found or access denied.");
}
$album_data = mysqli_fetch_assoc($album_result);
mysqli_stmt_close($album_stmt);

// Handle photo deletion
if (isset($_GET['delete_photo'])) {
    $photo_id = intval($_GET['delete_photo']);
    
    // Verify photo belongs to this album and user owns the album
    $photo_sql = "SELECT p.photo_path FROM photos p 
                  JOIN albums a ON p.album_id = a.album_id 
                  WHERE p.photo_id = ? AND a.album_id = ? AND a.user_id = ? LIMIT 1";
    $photo_stmt = mysqli_prepare($con, $photo_sql);
    mysqli_stmt_bind_param($photo_stmt, "iii", $photo_id, $album_id, $user_id);
    mysqli_stmt_execute($photo_stmt);
    $photo_result = mysqli_stmt_get_result($photo_stmt);
    
    if ($row = mysqli_fetch_assoc($photo_result)) {
        // Delete physical file
        if (file_exists($row['photo_path'])) {
            unlink($row['photo_path']);
        }
        
        // Delete from database
        $delete_sql = "DELETE FROM photos WHERE photo_id = ?";
        $delete_stmt = mysqli_prepare($con, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "i", $photo_id);
        mysqli_stmt_execute($delete_stmt);
        mysqli_stmt_close($delete_stmt);
    }
    mysqli_stmt_close($photo_stmt);
    
    header("Location: add_photos.php?album_id=$album_id");
    exit();
}

// Handle photo upload
if (isset($_POST['upload_photos'])) {
    $album_dir = "uploads/$album_id";
    if (!is_dir($album_dir)) {
        mkdir($album_dir, 0777, true);
    }

    $upload_count = 0;
    
    foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
        if ($_FILES['photos']['error'][$key] == 0) {
            $file_name = basename($_FILES['photos']['name'][$key]);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Validate file type
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($file_ext, $allowed_extensions)) {
                continue;
            }
            
            // Validate file size (max 5MB)
            if ($_FILES['photos']['size'][$key] > 5242880) {
                continue;
            }

            // Generate unique filename
            $new_filename = uniqid("img_") . "." . $file_ext;
            $target_path = "$album_dir/" . $new_filename;

            if (move_uploaded_file($tmp_name, $target_path)) {
                // Insert using prepared statement
                $insert_sql = "INSERT INTO photos (album_id, photo_path) VALUES (?, ?)";
                $insert_stmt = mysqli_prepare($con, $insert_sql);
                mysqli_stmt_bind_param($insert_stmt, "is", $album_id, $target_path);
                
                if (mysqli_stmt_execute($insert_stmt)) {
                    $upload_count++;
                }
                mysqli_stmt_close($insert_stmt);
            }
        }
    }

    echo "<script>alert('$upload_count photo(s) uploaded successfully!'); window.location.href='add_photos.php?album_id=$album_id';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Photos</title>
    <link rel="stylesheet" href="creat.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding-top: 70px;
            min-height: 100vh;
        }

        /* Navbar Styles */
        nav {
            position: fixed;
            margin-top: -70px;
            width: 100%;
            height: 70px;
            background: antiquewhite;
            display: flex;
            text-align: center;
            align-items: flex-end;
            justify-content: space-between;
            align-items: center;
            padding: 0 1375px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        nav ul li a {
            color: black;
            text-decoration: none;
            font-size: 16px;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: #007bff;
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


        /* User Menu Wrapper */
        .user-menu-wrapper {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 8px;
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
            flex-shrink: 0;
        }

        .dropdown-arrow.rotate {
            transform: rotate(180deg);
        }

        /* Dropdown Menu */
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
            z-index: 1001;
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

        /* Main Content */
        .container {
            padding: 40px;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        form {
            background: white;
            padding: 20px;
            max-width: 400px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        form label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .file-info {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .photo-box {
            position: relative;
            width: 150px;
            height: 150px;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .delete-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: red;
            color: white;
            font-size: 11px;
            padding: 3px 6px;
            border-radius: 3px;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        .delete-btn:hover {
            background: darkred;
        }

        @media (max-width: 768px) {
            nav {
                padding: 12px 16px;
            }

            nav ul {
                gap: 16px;
            }

            .container {
                padding: 20px;
            }

            .dropdown-menu {
                right: -10px;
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

<div class="container">
    <h2>Manage Photos in Album: <u><?php echo htmlspecialchars($album_data['album_name']); ?></u></h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Select Photos:</label>
        <input type="file" name="photos[]" multiple required accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
        <p class="file-info">Allowed: JPG, JPEG, PNG, GIF, WEBP (Max 5MB each)</p>
        <button type="submit" name="upload_photos">Upload</button>
    </form>

    <div class="gallery">
    <?php
    // Fetch photos using prepared statement
    $photos_sql = "SELECT * FROM photos WHERE album_id = ? ORDER BY uploaded_at DESC";
    $photos_stmt = mysqli_prepare($con, $photos_sql);
    mysqli_stmt_bind_param($photos_stmt, "i", $album_id);
    mysqli_stmt_execute($photos_stmt);
    $photos_result = mysqli_stmt_get_result($photos_stmt);

    if (mysqli_num_rows($photos_result) == 0) {
        echo "<p>No photos found.</p>";
    }

    while ($row = mysqli_fetch_assoc($photos_result)) {
        $photo_id = intval($row['photo_id']);
        $photo_path = htmlspecialchars($root . $row['photo_path']);
        
        echo "
        <div class='photo-box'>
            <img src='$photo_path' alt='photo'>
            <a class='delete-btn' href='add_photos.php?album_id=$album_id&delete_photo=$photo_id'
               onclick=\"return confirm('Delete this photo?');\">X</a>
        </div>";
    }
    mysqli_stmt_close($photos_stmt);
    ?>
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
mysqli_close($con);
?>