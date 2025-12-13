<?PHP
include("../INCLUDE/backbutton.php");
include("../INCLUDE/connection.php");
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
    <?php

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM albums WHERE user_id='$user_id'";
$result = mysqli_query($con, $sql);
?>

<form action="process_share_album.php" method="POST">
    <table>
        <tr>
            <th>Select</th>
            <th>Album Name</th>
            <th>Action</th>
        </tr>

        <?php while ($album = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><input type="checkbox" name="album_ids[]" value="<?php echo $album['id']; ?>"></td>
            <td><?php echo $album['album_name']; ?></td>
            <td><a href="view_photos.php?album_id=<?php echo $album['id']; ?>">View</a></td>
        </tr>
        <?php } ?>
    </table>

    <label>Share with User ID:</label>
    <input type="number" name="share_user_id" required>
    <button type="submit">Share Album</button>
</form>

    </body>
<?php
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM albums WHERE user_id='$user_id'";
$result = mysqli_query($con, $sql);
?>

<h2>Your Albums</h2>

<form action="share_albums_action.php" method="POST">
<table border="1" cellpadding="10">
<tr>
    <th>Select</th>
    <th>Album Name</th>
    <th>Created At</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><input type="checkbox" name="album_ids[]" value="<?= $row['album_id'] ?>"></td>
    <td><?= $row['album_name'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>
</table>

<br>
<label>Share with (User ID):</label>
<input type="number" name="shared_to" required>

<br><br>
<button type="submit">Share Album</button>
</form>

   <?php


$user_id = $_SESSION['user_id'];
$albums = mysqli_query($con, "SELECT * FROM albums WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Albums</title>
<style>

    .album-box {
        width: 200px;
        padding: 20px;
        margin: 10px;
        background: #fff;
        text-align: center;
        border-radius: 8px;
        display: inline-block;
        cursor: pointer;
        border: 1px solid #ccc;
    }

    .album-box p{
        color: #5cb85c ;
    }

    .album-box img { width: 70px; margin-bottom: 10px; }

    #photoSection { display: none; }
    .photo {
        width: 200px;
        height: 150px;
        object-fit: cover;
        margin: 10px;
        border-radius: 6px;
    }

       .back {
    position: fixed;  
    display: flex;     
    top: 10px;       
    left: 10px;
    padding: 8px 15px;
    font-size: 16px;
    font-weight: bold;
    background-color: lightblue;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;       
}

.back:hover {
    background-color: deepskyblue;  
}

.aa {

    position: fixed;
    top: 0;
    left: 0;
    width: 100%;  
    height: 50px; 
}
h3{
    margin-left: 700px; ;
    color:  #5cb85c  ;
    font-size: larger;
    border-radius: 3px;
}

.user-item{
    justify-content: center;
    display: flex;
    align-items: center;
    background-color: antiquewhite;
}
</style>

<script>
function showPhotos(albumId, albumName) {

    document.getElementById('albumSection').style.display = 'none';
    document.getElementById('photoSection').style.display = 'block';
    document.getElementById('albumTitle').innerHTML = albumName;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "load_photo.php?album_id=" + albumId, true);
    xhr.onload = function() {
        document.getElementById('photosContainer').innerHTML = this.responseText;

        setTimeout(() => {
            const selectBtn = document.getElementById('selectBtn');
            const shareBtn = document.getElementById('shareBtn');
            const checkboxes = document.querySelectorAll('.photo-checkbox');

            if (selectBtn) {
                selectBtn.addEventListener('click', () => {
                    checkboxes.forEach(box => box.style.display = 'inline-block');
                    shareBtn.style.display = 'inline-block';
                    selectBtn.style.display = 'none';
                });
            }

            checkboxes.forEach(box => {
                box.addEventListener('change', () => {
                    const selected = document.querySelectorAll('.photo-checkbox:checked').length;
                    shareBtn.disabled = selected === 0;
                });
            });

        }, 100);
    };

    xhr.send();
}


function goBack() {
    document.getElementById('photoSection').style.display = 'none';
    document.getElementById('albumSection').style.display = 'flex';
}
</script>

</head>
<body>


<div id="albumSection">
<?php while ($row = mysqli_fetch_assoc($albums)) { ?>
    <div class="album-box" onclick="showPhotos(<?php echo $row['album_id'];?>, '<?php echo $row['album_name'];?>')">
        <img src="folder_icon.png">
        <p><?php echo $row['album_name'];?></p>
    </div>
<?php } ?>
</div>

<div id="photoSection">
    <button class="back" onclick="goBack()">Back</button>
    <h3 id="albumTitle"></h3>
    <div id="photosContainer"></div>
</div>

</body>
</html>

