<?php

include("../INCLUDE/connection.php");

if (!isset($_GET['album_id'])) {
    die("No album ID provided.");
}

$album_id = $_GET['album_id'];
$user_id = $_SESSION['user_id']; 

$users = mysqli_query($con, 
    "SELECT id, name, email FROM user_master WHERE id != '$user_id'"
);

$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Photos</title>

<style>
.photo-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    padding: 20px;
}
.photo-box {
    position: relative;
    cursor: pointer;
}
.photo {
    width: 260px;
    height: 170px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #ddd;
}
.photo-checkbox {
    position: absolute;
    top: 8px;
    left: 8px;
    width: 22px;
    height: 22px;
    cursor: pointer;
    display: none;
}
button {
    margin: 15px;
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
button:active {
    background: #1976D2;
}
.share-header {
    margin-top: 20px;
    display: none;
    padding-left: 20px;
}
.share-table {
    width: 92%;
    margin: 20px auto;
    border-collapse: collapse;
    background: #fff;
    font-size: 15px;
    display: none;
}
.share-table th,
.share-table td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}
.share-table th {
    background: #efefef;
    font-weight: bold;
    color: #333;
}
.user-checkbox {
    transform: scale(1.3);
    cursor: pointer;
}
</style>

</head>
<body>

<h2 style="padding-left: 20px;">Select Photos</h2>

<form method="POST" action="share_photos.php">
<input type="hidden" name="album_id" value="<?php echo $album_id; ?>">

<div class="photo-container">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($photo = mysqli_fetch_assoc($result)) {
        echo '
        <div class="photo-box">
            <input type="checkbox" name="selected_photos[]" value="'.$photo['photo_id'].'" class="photo-checkbox">
            <img src="' . $photo['photo_path'] . '" class="photo">
        </div>';
    }
} else {
    echo "<p style='padding:20px;'>No photos found in this album.</p>";
}
?>

</div>

<button type="button" id="selectBtn">Select</button>

<h3 class="share-header">Select users to share with:</h3>

<table class="share-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Select</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if(mysqli_num_rows($users) > 0){
            while($u = mysqli_fetch_assoc($users)){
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

<button type="submit" id="shareBtn" disabled>Share Selected</button>

</form>

<script>
    function updateShareButton() {
        const shareBtn = document.getElementById('shareBtn');
        const photoChecked = document.querySelectorAll('.photo-checkbox:checked').length;
        const userChecked = document.querySelectorAll('.user-checkbox:checked').length;
        shareBtn.disabled = !(photoChecked > 0 && userChecked > 0);
    }

    const selectBtn = document.getElementById('selectBtn');
    const photoBoxes = document.querySelectorAll('.photo-box');
    const checkboxes = document.querySelectorAll('.photo-checkbox');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    const shareTable = document.querySelector('.share-table');
    const shareHeader = document.querySelector('.share-header');
    const shareBtn = document.getElementById('shareBtn');

    selectBtn.addEventListener('click', function() {
        checkboxes.forEach(cb => cb.style.display = 'inline-block');
        shareTable.style.display = 'table';
        shareHeader.style.display = 'block';
        shareBtn.style.display = 'inline-block';
        selectBtn.style.display = 'none';
    });

    userCheckboxes.forEach(cb => cb.addEventListener('change', updateShareButton));
    checkboxes.forEach(cb => cb.addEventListener('change', updateShareButton));

    photoBoxes.forEach(box => {
        box.addEventListener('click', function() {
            const cb = box.querySelector('.photo-checkbox');
            if (cb && cb.style.display !== 'none') {
                cb.checked = !cb.checked;
                updateShareButton();
            }
        });
    });


    document.addEventListener("DOMContentLoaded", function () {
    const selectBtn = document.getElementById("selectBtn");
    const shareBtn = document.getElementById("shareBtn");
    const checkboxes = document.querySelectorAll(".photoCheckbox");

    let selectMode = false;

    selectBtn.addEventListener("click", function () {
        selectMode = !selectMode;
        checkboxes.forEach(cb => {
            cb.style.display = selectMode ? "block" : "none";
            cb.checked = false;
        });

        shareBtn.disabled = true;
        selectBtn.textContent = selectMode ? "Cancel" : "Select";
    });

    checkboxes.forEach(cb => {
        cb.addEventListener("change", function () {
            const anyChecked = document.querySelectorAll(".photoCheckbox:checked").length > 0;
            shareBtn.disabled = !anyChecked;
        });
    });
});

</script>

</body>
</html>
