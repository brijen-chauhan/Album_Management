<?php 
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
h3 {
    margin-left: 700px;
    color: #5cb85c;
    font-size: larger;
    border-radius: 3px;
}
</style>

<nav>
    <div class="nav-brand"><p>Your Albums</p></div>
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

    <h3 id="albumShareHeader" style="margin-top: 30px; display: none; margin-left: 20px;">
        Select users to share with:
    </h3>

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
            while($u = mysqli_fetch_assoc($users_to_share_with)){
                echo "
                <tr>
                    <td>{$u['name']}</td>
                    <td>{$u['email']}</td>
                    <td><input type='checkbox' class='user-checkbox' name='share_to[]' value='{$u['id']}'></td>
                </tr>";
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
let isSelectionMode = false;

window.addEventListener('load', function() {
    const selectAlbumBtn = document.getElementById('selectAlbumBtn');
    const shareAlbumBtn = document.getElementById('shareAlbumBtn');
    const albumCheckboxes = document.querySelectorAll('.album-checkbox');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    const albumShareTable = document.getElementById('albumShareTable');
    const albumShareHeader = document.getElementById('albumShareHeader');

    function updateShareButton() {
        const albumsChecked = document.querySelectorAll('.album-checkbox:checked').length;
        const usersChecked = document.querySelectorAll('.user-checkbox:checked').length;
        shareAlbumBtn.disabled = !(albumsChecked > 0 && usersChecked > 0);
    }

    function toggleSelectionMode() {
        isSelectionMode = !isSelectionMode;

        albumCheckboxes.forEach(cb => {
            cb.style.display = isSelectionMode ? "inline-block" : "none";
            if (!isSelectionMode) cb.checked = false;
        });

        albumShareTable.style.display = isSelectionMode ? "table" : "none";
        albumShareHeader.style.display = isSelectionMode ? "block" : "none";
        shareAlbumBtn.style.display = isSelectionMode ? "inline-block" : "none";
        shareAlbumBtn.disabled = true;

        selectAlbumBtn.textContent = isSelectionMode ? "Cancel" : "Select";
    }

    selectAlbumBtn.addEventListener('click', toggleSelectionMode);

    userCheckboxes.forEach(cb => cb.addEventListener('change', updateShareButton));
    albumCheckboxes.forEach(cb => cb.addEventListener('change', updateShareButton));

    document.querySelectorAll('.album-box').forEach(box => {
        const cb = box.querySelector('.album-checkbox');
        const albumId = cb.value;
        const albumName = box.querySelector('p').textContent;

        // Prevent check toggle when clicking checkbox directly
        cb.addEventListener('click', e => e.stopPropagation());

        box.addEventListener('click', () => {
            if (isSelectionMode) {
                cb.checked = !cb.checked;
                updateShareButton();
            } else {
                showPhotos(albumId, albumName);
            }
        });
    });
});
</script>

</body>
</html>
