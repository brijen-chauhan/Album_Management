<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_GET['album_id'])) {
    die("No album ID");
}

$album_id = $_GET['album_id'];
$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);

echo '<style>
.photo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
}
.photo-card {
    position: relative;
    border: 1px solid #ccc;
    padding: 8px;
    background: #fff;
    border-radius: 8px;
    text-align: center;
}
.photo-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 6px;
}
.photo-checkbox {
    position: absolute;
    top: 10px;
    left: 10px;
    width: 18px;
    height: 18px;
    display: none;
}
#shareBtn {
    display: none;
}
#shareBtn.enabled {
    display: inline-block;
}
</style>';

if (mysqli_num_rows($result) > 0) {
    echo '<div class="photo-grid">';
    while ($photo = mysqli_fetch_assoc($result)) {
        echo '
        <div class="photo-card">
            <input type="checkbox" class="photo-checkbox" name="photos[]" value="'.$photo['photo_id'].'">
            <img src="../Uploads/'.$photo['photo_name'].'" alt="">
        </div>';
    }
    echo '</div>';

    echo '
    <button id="selectBtn">Select Photos</button>
    <button id="shareBtn" disabled>Share</button>

    <script>
    const selectBtn = document.getElementById("selectBtn");
    const shareBtn = document.getElementById("shareBtn");
    const checkboxes = document.querySelectorAll(".photo-checkbox");

    if (selectBtn) {
        selectBtn.addEventListener("click", () => {
            checkboxes.forEach(cb => cb.style.display = "block");
            shareBtn.style.display = "inline-block";
            selectBtn.style.display = "none";
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener("change", () => {
            const selected = document.querySelectorAll(".photo-checkbox:checked").length;
            shareBtn.disabled = selected === 0;
        });
    });
    </script>
    ';
} else {
    echo "<p>No photos found.</p>";
}
?>
