<?php
session_start();
include("../INCLUDE/backbutton.php");
include("../INCLUDE/connection.php");

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    // redirect to login or show error
    header("Location: user_login.php");
    exit;
}

// Fetch albums and users
$albums = mysqli_query($con, "SELECT * FROM albums WHERE user_id='" . mysqli_real_escape_string($con, $user_id) . "'");
$users_to_share_with = mysqli_query($con,
    "SELECT id, name, email FROM user_master WHERE id != '" . mysqli_real_escape_string($con, $user_id) . "'"
);

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Your Albums</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
    body { background-color:#f0f0f0; margin:0; font-family:Arial, sans-serif; }
    nav { display:flex; justify-content:flex-end; align-items:center; padding:15px 30px; border-bottom:1px solid #ddd; background:#fff; box-shadow:0 2px 4px rgba(0,0,0,0.05); }
    ul { display:flex; gap:20px; margin:0; padding:0; list-style:none; align-items:center; }
    li a { color:#000; text-decoration:none; font-size:17px; }
    .nav-brand { margin-right:650px; display:flex; align-items:center; }
    .nav-brand p { font-size:1.2em; font-weight:700; color:#5cb85c; margin:0; }
    .share-controls, .photo-controls { display:flex; align-items:center; gap:12px; margin:20px; }
    .album-box { position:relative; width:200px; padding:18px; margin:10px; background:#fff; text-align:center; border-radius:8px; display:inline-block; cursor:pointer; border:1px solid #ccc; }
    .album-box img { width:70px; margin-bottom:10px; }
    .album-checkbox, .photo-checkbox { position:absolute; top:10px; right:10px; width:20px; height:20px; display:none; cursor:pointer; }
    button { padding:10px 18px; border:none; background:#5cb85c; color:#fff; border-radius:8px; font-size:15px; cursor:pointer; }
    button.secondary { background:#007bff; }
    button.ghost { background:#aaa; }
    button[disabled] { opacity:0.5; cursor:not-allowed; }
    #userSelect { min-width:220px; min-height:80px; }
    #albumSection, #photosContainer { display:flex; flex-wrap:wrap; }
    #photoSection { display:none; padding:0 20px 40px; }
    .photo-box { position:relative; width:200px; margin:10px; border-radius:6px; overflow:hidden; text-align:center; background:#fff; padding:8px; }
    .photo-box img { width:100%; height:140px; object-fit:cover; display:block; }
    .back { position:fixed; top:10px; left:10px; padding:8px 12px; font-weight:bold; background:lightblue; color:#fff; border-radius:5px; border:none; cursor:pointer; }
    .controls-left { margin-left:20px; }
    .hidden { display:none !important; }
</style>
</head>
<body>

<nav>
    <div class="nav-brand"><p>Your Albums</p></div>
    <ul>
        <li><a href="#">How_To_Use</a></li>
        <li><a href="#">Contact_Us</a></li>
        <li>
            <div class="logo">
                <img src="profile.png" id="profile-trigger" style="width:36px;height:36px;border-radius:50%;cursor:pointer;">
                <div id="dropdown-menu" style="position:absolute; right:10px; top:60px; background:#fff; border-radius:8px; display:none; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
                    <a href="ajax/update.php" style="display:block;padding:10px 14px;text-decoration:none;color:#000;">Update</a>
                    <a href="user_login.php" style="display:block;padding:10px 14px;text-decoration:none;color:#000;border-top:1px solid #eee;">Log Out</a>
                </div>
            </div>
        </li>
    </ul>
</nav>

<!-- ALBUM SHARE FORM -->
<form id="albumShareForm" action="process_share_album.php" method="POST">
    <div class="share-controls">
        <div class="controls-left">
            <button type="button" id="selectAlbumBtn">Select Albums</button>
            <button type="submit" id="shareAlbumBtn" disabled class="ghost">Share Selected Albums</button>
        </div>

        <!-- Multi-select dropdown for users (option B) -->
        <div style="margin-left:16px;">
            <label for="userSelect" style="display:block;margin-bottom:6px;">Select users to share with (hold Ctrl/Cmd):</label>
            <select id="userSelect" name="share_to[]" multiple>
                <?php
                // Rewind user result set and output options
                mysqli_data_seek($users_to_share_with, 0);
                if (mysqli_num_rows($users_to_share_with) > 0) {
                    while ($u = mysqli_fetch_assoc($users_to_share_with)) {
                        echo "<option value=\"" . h($u['id']) . "\">" . h($u['name']) . " — " . h($u['email']) . "</option>";
                    }
                } else {
                    echo '<option disabled>No other users</option>';
                }
                ?>
            </select>
        </div>
    </div>

    <!-- Album list -->
    <div id="albumSection">
        <?php while ($row = mysqli_fetch_assoc($albums)) { 
            // Make sure album_id exists; adjust field name if different
            $albumId = h($row['album_id'] ?? $row['id'] ?? '');
            $albumName = h($row['album_name'] ?? 'Untitled Album');
        ?>
            <div class="album-box" data-album-id="<?php echo $albumId; ?>">
                <input type="checkbox" name="selected_albums[]" value="<?php echo $albumId; ?>" class="album-checkbox">
                <img src="folder_icon.png" alt="album">
                <p><?php echo $albumName; ?></p>
            </div>
        <?php } ?>
    </div>
</form>

<!-- PHOTO SECTION (loaded by AJAX) -->
<div id="photoSection">
    <button class="back" onclick="goBack()">Back</button>

    <div class="photo-controls share-controls">
        <div class="controls-left">
            <button type="button" id="selectPhotoBtn" class="hidden">Select Photos</button>
            <button type="button" id="sharePhotoBtn" class="ghost hidden" disabled>Share Selected Photos</button>
        </div>

        <!-- Reuse the same user select for photos by cloning selected options when submitting -->
        <div style="margin-left:16px;">
            <label for="photoUserSelect" style="display:block;margin-bottom:6px;">Select users to share with (hold Ctrl/Cmd):</label>
            <!-- photoUserSelect is synced with #userSelect when photo share happens -->
            <select id="photoUserSelect" multiple></select>
        </div>
    </div>

    <h3 id="albumTitle" style="margin-left:20px;"></h3>
    <div id="photosContainer" style="margin-left:20px;"></div>

    <!-- Hidden form to submit photo shares -->
    <form id="photoShareForm" action="process_share_photo.php" method="POST" style="display:none;">
        <!-- JS will append hidden inputs here: selected_photos[] and share_to[] -->
    </form>
</div>

<script>
(function(){
    const selectAlbumBtn = document.getElementById('selectAlbumBtn');
    const shareAlbumBtn = document.getElementById('shareAlbumBtn');
    const albumCheckboxes = () => Array.from(document.querySelectorAll('.album-checkbox'));
    const userSelect = document.getElementById('userSelect');

    // Toggle album select mode
    selectAlbumBtn.addEventListener('click', function() {
        albumCheckboxes().forEach(cb => cb.style.display = 'inline-block');
        document.getElementById('shareAlbumBtn').classList.remove('ghost');
        selectAlbumBtn.style.display = 'none';
        // make sure share button disabled until selection valid
        updateAlbumShareButton();
    });

    function updateAlbumShareButton() {
        const numAlbums = albumCheckboxes().filter(cb => cb.checked).length;
        const numUsers = (userSelect.selectedOptions || []).length;
        shareAlbumBtn.disabled = !(numAlbums > 0 && numUsers > 0);
        // visual class control
        if (shareAlbumBtn.disabled) shareAlbumBtn.classList.add('ghost'); else shareAlbumBtn.classList.remove('ghost');
    }

    // update whenever user selection changes
    userSelect.addEventListener('change', updateAlbumShareButton);
    document.addEventListener('change', function(e){
        if (e.target && e.target.classList.contains('album-checkbox')) updateAlbumShareButton();
    });

    // Album box click: either toggle checkbox (when in select mode) or open photos
    document.querySelectorAll('.album-box').forEach(box => {
        const cb = box.querySelector('.album-checkbox');
        const albumId = box.getAttribute('data-album-id');
        const albumName = box.querySelector('p').textContent || 'Album';
        box.addEventListener('click', function(e) {
            // If checkboxes are visible, treat click as selection toggle
            if (cb.style.display === 'inline-block') {
                cb.checked = !cb.checked;
                updateAlbumShareButton();
                e.stopPropagation();
            } else {
                // normal click: open photos
                showPhotos(albumId, albumName);
            }
        });
        // prevent clicking checkbox from triggering parent click
        cb.addEventListener('click', function(ev){ ev.stopPropagation(); updateAlbumShareButton(); });
    });

    // PROFILE DROPDOWN HANDLING
    const profileTrigger = document.getElementById('profile-trigger');
    const dropdownMenu = document.getElementById('dropdown-menu');
    if (profileTrigger) {
        profileTrigger.addEventListener('click', function(e){
            dropdownMenu.style.display = (dropdownMenu.style.display === 'block') ? 'none' : 'block';
            e.stopPropagation();
        });
        window.addEventListener('click', function(ev){
            if (!dropdownMenu.contains(ev.target) && ev.target !== profileTrigger) dropdownMenu.style.display = 'none';
        });
    }

    // ----- PHOTO SECTION LOGIC -----
    const photoSection = document.getElementById('photoSection');
    const photosContainer = document.getElementById('photosContainer');
    const selectPhotoBtn = document.getElementById('selectPhotoBtn');
    const sharePhotoBtn = document.getElementById('sharePhotoBtn');
    const photoUserSelect = document.getElementById('photoUserSelect');
    const photoShareForm = document.getElementById('photoShareForm');
    const albumTitle = document.getElementById('albumTitle');

    function showPhotos(albumId, albumName) {
        // Hide album area, show photo area
        document.getElementById('albumSection').style.display = 'none';
        document.querySelector('.share-controls').style.display = 'none';
        photoSection.style.display = 'block';
        albumTitle.textContent = albumName;

        // load photos via AJAX
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'load_photo.php?album_id=' + encodeURIComponent(albumId), true);
        xhr.onload = function() {
            photosContainer.innerHTML = this.responseText;
            // After photos loaded, prepare photo boxes
            preparePhotoBoxes();
            // show select photo button
            selectPhotoBtn.classList.remove('hidden');
        };
        xhr.send();
    }

    function goBack() {
        // reset photo section and show albums
        photoSection.style.display = 'none';
        document.getElementById('albumSection').style.display = 'flex';
        document.querySelector('.share-controls').style.display = 'flex';
        // reset any photo checkboxes if present
        document.querySelectorAll('.photo-checkbox').forEach(cb => { cb.checked = false; cb.style.display = 'none'; });
        selectPhotoBtn.classList.add('hidden');
        sharePhotoBtn.classList.add('hidden');
        sharePhotoBtn.disabled = true;
        // also reset album select controls
        document.querySelectorAll('.album-checkbox').forEach(cb => { cb.checked = false; cb.style.display = 'none'; });
        selectAlbumBtn.style.display = 'inline-block';
        shareAlbumBtn.disabled = true;
        shareAlbumBtn.classList.add('ghost');
    }

    // expose goBack globally for inline onclick
    window.goBack = goBack;

    function preparePhotoBoxes() {
        // Expected: load_photo.php outputs .photo-box elements with data-photo-id and an <img>
        // If it doesn't include checkboxes, we'll add them now (hidden).
        const photoBoxes = Array.from(document.querySelectorAll('#photosContainer .photo-box'));
        photoBoxes.forEach(box => {
            const photoId = box.getAttribute('data-photo-id') || box.dataset.photoId;
            // if a checkbox already exists, keep it; otherwise create one
            let cb = box.querySelector('.photo-checkbox');
            if (!cb) {
                cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.className = 'photo-checkbox';
                cb.style.display = 'none';
                cb.value = photoId;
                cb.name = 'selected_photos[]';
                box.appendChild(cb);
            } else {
                cb.value = photoId;
                cb.style.display = 'none';
            }

            // Click on photo box toggles selection if in select mode, otherwise can be used for preview if you want
            box.addEventListener('click', function(e){
                if (cb.style.display === 'inline-block') {
                    cb.checked = !cb.checked; updatePhotoShareButton();
                    e.stopPropagation();
                } else {
                    // non-select click: maybe open larger preview (not implemented here)
                }
            });

            cb.addEventListener('click', function(e){
                e.stopPropagation();
                updatePhotoShareButton();
            });
        });

        // wire up selectPhotoBtn behavior
        selectPhotoBtn.addEventListener('click', function(){
            // reveal all photo checkboxes
            document.querySelectorAll('.photo-checkbox').forEach(c => c.style.display = 'inline-block');
            sharePhotoBtn.classList.remove('hidden');
            selectPhotoBtn.classList.add('hidden');
            updatePhotoShareButton();
        });

        // wire up userSelect -> photoUserSelect sync (when users change)
        userSelect.addEventListener('change', syncUserSelects);
        // initial sync
        syncUserSelects();

        // wire up sharePhotoBtn click to submit hidden form
        sharePhotoBtn.addEventListener('click', function(){
            // build hidden form inputs
            buildAndSubmitPhotoForm();
        });
    }

    function updatePhotoShareButton() {
        const numPhotos = (Array.from(document.querySelectorAll('.photo-checkbox')) || []).filter(cb => cb.checked).length;
        const numUsers = (photoUserSelect.selectedOptions || []).length;
        sharePhotoBtn.disabled = !(numPhotos > 0 && numUsers > 0);
        if (sharePhotoBtn.disabled) sharePhotoBtn.classList.add('ghost'); else sharePhotoBtn.classList.remove('ghost');
    }

    function syncUserSelects(){
        // Copy userSelect options and selected state into photoUserSelect
        photoUserSelect.innerHTML = '';
        Array.from(userSelect.options).forEach(opt => {
            const newOpt = document.createElement('option');
            newOpt.value = opt.value;
            newOpt.textContent = opt.textContent;
            if (opt.selected) newOpt.selected = true;
            photoUserSelect.appendChild(newOpt);
        });
        updatePhotoShareButton();
        updateAlbumShareButton(); // keep album share button state correct
    }

    function buildAndSubmitPhotoForm() {
        // Clean previous inputs
        photoShareForm.innerHTML = '';
        // selected photo ids
        const selectedPhotos = Array.from(document.querySelectorAll('.photo-checkbox')).filter(c => c.checked).map(c => c.value);
        selectedPhotos.forEach(pid => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'selected_photos[]';
            inp.value = pid;
            photoShareForm.appendChild(inp);
        });
        // selected users (from photoUserSelect)
        const selectedUsers = Array.from(photoUserSelect.selectedOptions).map(o => o.value);
        selectedUsers.forEach(uid => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'share_to[]';
            inp.value = uid;
            photoShareForm.appendChild(inp);
        });
        // submit form
        photoShareForm.submit();
    }

    // Listen for changes on photo checkboxes to update share button state
    document.addEventListener('change', function(e){
        if (e.target && e.target.classList.contains('photo-checkbox')) updatePhotoShareButton();
    });

    // Also ensure album share form uses selected users from the multi-select (#userSelect) directly,
    // so process_share_album.php will receive selected_albums[] and share_to[].
    // No extra JS needed for album submission; the button is enabled only when both are selected.

})();
</script>
</body>
</html>
