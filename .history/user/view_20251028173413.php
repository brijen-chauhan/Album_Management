<?PHP
include("../INCLUDE/backbutton.php");
include("../INCLUDE/connection.php");

// Fetch the user ID after including connection.php which should start the session
$user_id = $_SESSION['user_id'];
$albums = mysqli_query($con, "SELECT * FROM albums WHERE user_id='$user_id'");

// Fetch users for the dropdown (excluding the logged-in user)
$users_to_share_with = mysqli_query($con, 
    "SELECT id, name, email FROM user_master WHERE id != '$user_id'"
);
?>
<body>
<style>
    /* ... (Keep existing styles from view.php) ... */

    /* Add new styles for the user selector and share button */
    .share-controls {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 20px 0 20px 20px; /* Adjusted margin */
    }

    .album-box {
        position: relative; /* Essential for positioning the checkbox */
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
    // Existing showPhotos and goBack functions remain here
    function showPhotos(albumId, albumName) {
        document.getElementById('albumSection').style.display = 'none';
        // Hide the share controls when viewing photos
        document.querySelector('.share-controls').style.display = 'none'; 

        document.getElementById('photoSection').style.display = 'block';
        document.getElementById('albumTitle').innerHTML = albumName;

        var xhr = new XMLHttpRequest();
        xhr.open("GET", "load_photo.php?album_id=" + albumId, true);
        xhr.onload = function() {
            document.getElementById('photosContainer').innerHTML = this.responseText;
            // Existing photo selection logic inside load_photo.php will handle the rest
        };

        xhr.send();
    }

    function goBack() {
        document.getElementById('photoSection').style.display = 'none';
        document.getElementById('albumSection').style.display = 'flex';
        // Show the share controls when returning to album view
        document.querySelector('.share-controls').style.display = 'flex';
    }


    // --- NEW Album Sharing Logic for Button State ---
    window.addEventListener('load', function() {
        const shareAlbumBtn = document.getElementById('shareAlbumBtn');
        const albumCheckboxes = document.querySelectorAll('.album-checkbox');
        const userSelect = document.getElementById('shareUserSelect'); 

        function updateAlbumShareButton() {
            // Check if at least one album is selected
            const albumChecked = document.querySelectorAll('.album-checkbox:checked').length;
            // Check if a user has been selected from the dropdown
            const userSelected = userSelect.value !== "";
            
            // The button is only enabled if both conditions are met
            shareAlbumBtn.disabled = !(albumChecked > 0 && userSelected);
        }

        // 1. Attach the update function to all album checkboxes
        albumCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateAlbumShareButton);
        });

        // 2. Attach the update function to the user select dropdown
        userSelect.addEventListener('change', updateAlbumShareButton);

        // 3. Optional: Click handler for the album-box to toggle the checkbox
        document.querySelectorAll('.album-box').forEach(box => {
            box.addEventListener('click', (event) => {
                // Prevent toggling if the click was directly on the checkbox or the inner elements
                if (event.target.classList.contains('album-checkbox') || event.target.tagName === 'IMG' || event.target.tagName === 'P') {
                    return;
                }
                
                // Find the checkbox inside the clicked box
                const cb = box.querySelector('.album-checkbox');
                if (cb) {
                    cb.checked = !cb.checked;
                    updateAlbumShareButton(); // Update button state after toggle
                }
            });
        });

        // Handle the profile dropdown (existing logic)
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