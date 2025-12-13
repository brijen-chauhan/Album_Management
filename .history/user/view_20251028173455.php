<?PHP
include("../INCLUDE/backbutton.php");
include("../INCLUDE/connection.php");

$user_id = $_SESSION['user_id'];
$albums = mysqli_query($con, "SELECT * FROM albums WHERE user_id='$user_id'");

$users_to_share_with = mysqli_query($con, 
    "SELECT id, name, email FROM user_master WHERE id != '$user_id'"
);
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

    .share-controls {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 20px 0 20px 20px;
    }

    .album-box {
        position: relative;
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
    
    .album-checkbox {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    #shareAlbumBtn {
        padding: 10px 25px;
        border: none;
        background: #5cb85c;
        color: white;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }
    
    #shareUserSelect {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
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

<form action="process_share_album.php" method="POST">
    
    <div class="share-controls">
        <label for="shareUserSelect" style="font-size: 16px; font-weight: bold;">Share selected albums with:</label>
        
        <select id="shareUserSelect" name="shared_to_user_id">
            <option value="" disabled selected>Select a User</option>
            <?php
            if (mysqli_num_rows($users_to_share_with) > 0) {
                while($u = mysqli_fetch_assoc($users_to_share_with)){
                    echo "<option value='{$u['id']}'>{$u['name']} ({$u['email']})</option>";
                }
            }
            ?>
        </select>
        
        <button type="submit" id="shareAlbumBtn" disabled>Share Albums</button>
    </div>

    <div id="albumSection" style="display: flex; flex-wrap: wrap;">
        <?php while ($row = mysqli_fetch_assoc($albums)) { ?>
            <div class="album-box" onclick="showPhotos(<?php echo $row['album_id'];?>, '<?php echo $row['album_name'];?>')">
                <input type="checkbox" name="selected_albums[]" value="<?php echo $row['album_id'];?>" class="album-checkbox">
                <img src="folder_icon.png">
                <p><?php echo $row['album_name'];?></p>
            </div>
        <?php } ?>
    </div>

</form>


<div id="photoSection">
    <button class="back" onclick="goBack()">Back</button>
    <h3 id="albumTitle"></h3>
    <div id="photosContainer"></div>
</div>

<script>
    function showPhotos(albumId, albumName) {
        document.getElementById('albumSection').style.display = 'none';
        document.querySelector('.share-controls').style.display = 'none'; 

        document.getElementById('photoSection').style.display = 'block';
        document.getElementById('albumTitle').innerHTML = albumName;

        var xhr = new XMLHttpRequest();
        xhr.open("GET", "load_photo.php?album_id=" + albumId, true);
        xhr.onload = function() {
            document.getElementById('photosContainer').innerHTML = this.responseText;
        };

        xhr.send();
    }

    function goBack() {
        document.getElementById('photoSection').style.display = 'none';
        document.getElementById('albumSection').style.display = 'flex';
        document.querySelector('.share-controls').style.display = 'flex';
    }


    window.addEventListener('load', function() {
        const shareAlbumBtn = document.getElementById('shareAlbumBtn');
        const albumCheckboxes = document.querySelectorAll('.album-checkbox');
        const userSelect = document.getElementById('shareUserSelect'); 

        function updateAlbumShareButton() {
            const albumChecked = document.querySelectorAll('.album-checkbox:checked').length;
            const userSelected = userSelect.value !== "";
            
            shareAlbumBtn.disabled = !(albumChecked > 0 && userSelected);
        }

        albumCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateAlbumShareButton);
        });

        userSelect.addEventListener('change', updateAlbumShareButton);

        document.querySelectorAll('.album-box').forEach(box => {
            box.addEventListener('click', (event) => {
                if (event.target.classList.contains('album-checkbox') || event.target.tagName === 'IMG' || event.target.tagName === 'P') {
                    return;
                }
                
                const cb = box.querySelector('.album-checkbox');
                if (cb) {
                    cb.checked = !cb.checked;
                    updateAlbumShareButton();
                }
            });
        });

        const profileTrigger = document.getElementById('profile-trigger');
        const dropdownMenu = document.getElementById('dropdown-menu');
        if (profileTrigger) {
            profileTrigger.addEventListener('click', function() {
                dropdownMenu.classList.toggle('show');
            });
        }
        window.addEventListener('click', function(event) {
            if (profileTrigger && dropdownMenu && !event.target.matches('#profile-trigger') && !dropdownMenu.contains(event.target)) {
                if (dropdownMenu.classList.contains('show')) {
                    dropdownMenu.classList.remove('show');
                }
            }
        });
    });
</script>
</body>
</html>