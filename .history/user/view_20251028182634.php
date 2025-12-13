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
        display: none;
    }

    #selectAlbumBtn,
    #shareAlbumBtn {
        padding: 10px 25px;
        border: none;
        background: #5cb85c;
        color: white;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin-left: 20px;
    }

    #shareAlbumBtn {
        display: none;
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
    color:  #5cb85c  ;
    font-size: larger;
    border-radius: 3px;
}

.album-share-table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background: #fff;
    font-size: 15px;
    display: none;
}

.album-share-table th,
.album-share-table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

.album-share-table th {
    background: #efefef;
    font-weight: bold;
    color: #333;
}

.user-checkbox {
    transform: scale(1.2);
    cursor: pointer;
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

<form action="process_share_album.php" method="POST">
    
    <div class="share-controls">
        <button type="button" id="selectAlbumBtn">Select Albums</button>
        <button type="submit" id="shareAlbumBtn" disabled>Share Selected Albums</button>
    </div>
    <h3 style="margin-top: 30px; display: none; margin-left: 20px;" id="albumShareHeader">Select users to share with:</h3>

    <table class="album-share-table" id="albumShareTable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Select</th>
            </tr>
        </thead>
        <tbody>
            <?php
            mysqli_data_seek($users_to_share_with, 0); 
            if(mysqli_num_rows($users_to_share_with) > 0){
                while($u = mysqli_fetch_assoc($users_to_share_with)){
                    echo "
                    <tr>
                        <td>{$u['name']}</td>
                        <td>{$u['email']}</td>
                        <td><input type='checkbox' class='user-checkbox' name='share_to[]' value='{$u['id']}'></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No users available.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div id="albumSection" style="display: flex; flex-wrap: wrap;">
        <?php while ($row = mysqli_fetch_assoc($albums)) { ?>
            <div class="album-box">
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
        document.getElementById('albumShareTable').style.display = 'none';
        document.getElementById('albumShareHeader').style.display = 'none';
        document.getElementById('selectAlbumBtn').style.display = 'none';
        document.getElementById('shareAlbumBtn').style.display = 'none';


        document.getElementById('photoSection').style.display = 'block';
        document.getElementById('albumTitle').innerHTML = albumName;

        var xhr = new XMLHttpRequest();
        xhr.open("GET", "load_photo.php?album_id=" + albumId, true);
        xhr.onload = function() {
            const responseText = this.responseText;
            const container = document.getElementById('photosContainer');
            
            // THE FIX: Extract the script content using regex
            const scriptRegex = /<script>([\s\S]*?)<\/script>/i;
            const scriptMatch = responseText.match(scriptRegex);
            let htmlContent = responseText;

            if (scriptMatch) {
                // 1. Remove the script from the HTML content
                htmlContent = responseText.replace(scriptRegex, '');
            }

            // 2. Inject the HTML content first (excluding the script)
            container.innerHTML = htmlContent;

            // 3. Create a new script element and execute the code manually
            if (scriptMatch) {
                const scriptContent = scriptMatch[1];
                const scriptElement = document.createElement('script');
                scriptElement.textContent = scriptContent;
                container.appendChild(scriptElement);
            }
        };

        xhr.send();
    }

    function goBack() {
        document.getElementById('photoSection').style.display = 'none';
        document.getElementById('albumSection').style.display = 'flex';
        document.querySelector('.share-controls').style.display = 'flex';
        document.getElementById('selectAlbumBtn').style.display = 'inline-block';
        
        document.querySelectorAll('.album-checkbox').forEach(cb => {
             cb.checked = false;
             cb.style.display = 'none';
        });
        document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = false);

        document.getElementById('albumShareTable').style.display = 'none';
        document.getElementById('albumShareHeader').style.display = 'none';
        document.getElementById('shareAlbumBtn').style.display = 'none';
        document.getElementById('shareAlbumBtn').disabled = true;

    }


    window.addEventListener('load', function() {
        const selectAlbumBtn = document.getElementById('selectAlbumBtn');
        const shareAlbumBtn = document.getElementById('shareAlbumBtn');
        const albumCheckboxes = document.querySelectorAll('.album-checkbox');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const albumShareTable = document.getElementById('albumShareTable');
        const albumShareHeader = document.getElementById('albumShareHeader');
        const profileTrigger = document.getElementById('profile-trigger');
        const dropdownMenu = document.getElementById('dropdown-menu');

        function updateAlbumShareButton() {
            const albumChecked = document.querySelectorAll('.album-checkbox:checked').length;
            const userChecked = document.querySelectorAll('.user-checkbox:checked').length;
            
            shareAlbumBtn.disabled = !(albumChecked > 0 && userChecked > 0);
        }

        if (selectAlbumBtn) {
            selectAlbumBtn.addEventListener('click', function() {
                albumCheckboxes.forEach(cb => cb.style.display = 'inline-block');
                albumShareTable.style.display = 'table';
                albumShareHeader.style.display = 'block';
                shareAlbumBtn.style.display = 'inline-block';
                selectAlbumBtn.style.display = 'none';
                updateAlbumShareButton();
            });
        }

        userCheckboxes.forEach(function(cb) {
            cb.addEventListener('change', updateAlbumShareButton);
        });
        
        albumCheckboxes.forEach(function(cb) {
            cb.addEventListener('change', updateAlbumShareButton);
        });

        document.querySelectorAll('.album-box').forEach(box => {
            const cb = box.querySelector('.album-checkbox');
            const albumId = cb.value;
            const albumName = box.querySelector('p').textContent;

            if (cb) {
                cb.addEventListener('click', (event) => {
                    event.stopPropagation();
                });
            }
            
            box.addEventListener('click', () => {
                if (cb.style.display === 'inline-block') {
                    cb.checked = !cb.checked;
                    updateAlbumShareButton();
                } else {
                    showPhotos(albumId, albumName);
                }
            });
        });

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