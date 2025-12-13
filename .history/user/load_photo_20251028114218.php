<?php
include("../INCLUDE/connection.php");

$album_id = $_GET['album_id'];
$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);
?>

<form method="POST" action="share_photos.php">
<div class="photo-container">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($photo = mysqli_fetch_assoc($result)) {
        echo '
        <div class="photo-box">
           <input type="checkbox" name="selected_photos[]" value="'.$photo['photo_id'].'" class="photo-checkbox" style="display:none;">
            <img src="'.$root.$photo['photo_path'].'" class="photo">
        </div>';
    }
} else {
    echo "<p>No photos uploaded in this album.</p>";
}
?>

</div>

<button type="button" id="selectBtn">Select</button>
<button type="submit" id="shareBtn" disabled hidden>Share Selected</button>

</form>

<style>
.photo-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}
.photo-box {
    position: relative;
}
.photo {
    width: 250px;
    height: 160px;
    object-fit: cover;
    display: block;
}
.photo-checkbox {
    position: absolute;
    top: 8px;
    left: 8px;
    width: 20px;
    height: 20px;
    cursor: pointer;
}
#selectBtn,
#shareBtn {
    margin-top: 20px;
    padding: 10px 25px;
    border: none;
    background: #2196F3;
    color: white;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}

#shareBtn {
    display: none;
}

#selectBtn:active {
    background: #1976D2;
}

</style>

<script>
window.onload = function() {
    const selectBtn = document.getElementById('selectBtn');
    const shareBtn = document.getElementById('shareBtn');
    const checkboxes = document.querySelectorAll('.photo-checkbox');

    if (!selectBtn) {
        console.error("Select button not found");
        return;
    }

    selectBtn.addEventListener('click', function() {
        console.log("Select button clicked");

        checkboxes.forEach(cb => {
            cb.style.display = "block";
        });

        shareBtn.style.display = "inline-block";
        selectBtn.style.display = "none";
    });

    checkboxes.forEach(box => {
        box.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll('.photo-checkbox:checked').length;
            shareBtn.disabled = checkedCount === 0;
        });
    });
};
</script>

