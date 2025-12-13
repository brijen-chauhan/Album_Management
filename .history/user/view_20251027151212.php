<?PHP
include("../INCLUDE/backbutton.php");
?>
<body>
<style>
    
        body {
            background-color: #f0f0f0;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        nav {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 15px 30px;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            background-color: #fff;
            margin-top: 0px;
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

    
        .logo {
            position: relative;
            display: inline-block;
            margin-left: 20px;
        }

        .logo img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .logo img:hover {
            transform: scale(1.05);
        }

    
        .dropdown-menu {
            position: absolute;
            top: 50px; 
            right: 0;
            background-color: #fff;
            min-width: 120px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            color: black;
            padding: 10px;
            text-decoration: none;
            display: block;
            font-size: 14px;
            text-align: center;
        }

        .dropdown-item:hover {
            background-color: #f1f1f1;
        }

        .dropdown-item.log-out {
            border-top: 1px solid #ddd;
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
}
      
</style>
<nav>
         <div class="nav-brand">
                <p>Your Albums</p>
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
    </body>

   <?php
session_start();
$con = mysqli_connect("localhost", "root", "", "Album_Management");
$user_id = $_SESSION['user_id'];
$albums = mysqli_query($con, "SELECT * FROM albums WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Albums</title>

<style>
body {
    font-family: Arial;
    background: #eef1f5;
    margin: 0;
    padding: 20px;
}

/* Album Cards */
#albumSection {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    animation: fadeShow 0.4s;
}
.album-box {
    width: 180px;
    background: #fff;
    padding: 18px;
    border-radius: 10px;
    cursor: pointer;
    text-align: center;
    border: 1px solid #ddd;
    transition: 0.3s;
}
.album-box:hover {
    transform: scale(1.05);
    box-shadow: 0 0 8px rgba(0,0,0,0.15);
}
.album-box img {
    width: 60px;
}

/* Photo Section */
#photoSection {
    display: none;
    animation: fadeShow 0.4s;
}
.photo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, 180px);
    gap: 12px;
    justify-content: center;
}
.photo {
    width: 180px;
    height: 140px;
    object-fit: cover;
    border-radius: 8px;
    cursor: pointer;
    transition: transform .3s;
}
.photo:hover {
    transform: scale(1.1);
}

/* Buttons */
.back-btn, .upload-btn {
    background: #007bff;
    color: #fff;
    padding: 8px 14px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    margin: 8px 0;
}
.back-btn:hover, .upload-btn:hover {
    background: #0056b3;
}

/* Image Popup */
#popup {
    display: none;
    position: fixed;
    top:0;left:0;width:100%;height:100%;
    background: rgba(0,0,0,0.8);
    justify-content: center;
    align-items: center;
}
#popup img {
    width: 60%;
    border-radius: 10px;
}
#popupClose {
    position: fixed;
    top:20px;
    right:40px;
    font-size: 22px;
    color:#fff;
    cursor:pointer;
}

/* Delete Icon */
.del-btn {
    position: absolute;
    top:5px;
    right:5px;
    background: red;
    border:none;
    color:white;
    padding:3px 6px;
    border-radius:50%;
    cursor:pointer;
    font-size: 12px;
}

/* Animations */
@keyframes fadeShow {
    from {opacity: 0;}
    to {opacity: 1;}
}
</style>

<script>
function showPhotos(albumId, albumName) {
    document.getElementById('albumSection').style.display = 'none';
    document.getElementById('photoSection').style.display = 'block';
    document.getElementById('albumTitle').innerHTML = albumName;
    document.getElementById('albumId').value = albumId;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "load_photos.php?album_id=" + albumId, true);
    xhr.onload = function() {
        document.getElementById('photosContainer').innerHTML = this.responseText;
    }
    xhr.send();
}

function goBack() {
    document.getElementById('photoSection').style.display = 'none';
    document.getElementById('albumSection').style.display = 'flex';
}

function openImage(imgSrc) {
    document.getElementById('popupImg').src = imgSrc;
    document.getElementById('popup').style.display = 'flex';
}

function closePopup() {
    document.getElementById('popup').style.display = 'none';
}
</script>

</head>
<body>

<!-- Album Section -->
<div id="albumSection">
<?php while ($row = mysqli_fetch_assoc($albums)) { ?>
    <div class="album-box" onclick="showPhotos(<?php echo $row['album_id'];?>, '<?php echo $row['album_name'];?>')">
        <img src="folder_icon.png">
        <p><?php echo $row['album_name'];?></p>
    </div>
<?php } ?>
</div>



<!-- Photo Section -->
<div id="photoSection">
    <button class="back-btn" onclick="goBack()">Back</button>
    <h3 id="albumTitle"></h3>

    <!-- Upload form -->
    <form action="upload_photo.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="album_id" id="albumId">
        <input type="file" name="photo" required>
        <button class="upload-btn" type="submit">Upload Photo</button>
    </form>

    <div id="photosContainer" class="photo-grid"></div>
</div>



<!-- Popup Viewer -->
<div id="popup" onclick="closePopup()">
    <span id="popupClose" onclick="closePopup()">✖</span>
    <img id="popupImg">
</div>

</body>
</html>
