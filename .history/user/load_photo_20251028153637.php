<?php
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}

if (!isset($_GET['album_id'])) {
    die("No album ID provided.");
}

$album_id = $_GET['album_id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Photos</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.1/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

<style>
.photo-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}
.photo-box {
    position: relative;
    cursor: pointer;
}
.photo {
    width: 250px;
    height: 160px;
    object-fit: cover;
    display: block;
    border-radius: 8px;
}
.photo-checkbox {
    position: absolute;
    top: 8px;
    left: 8px;
    width: 20px;
    height: 20px;
    cursor: pointer;
    display: none;
}
#selectBtn, #shareBtn {
    margin-top: 20px;
}
</style>

</head>
<body class="container mt-4">

<h2>Select Photos to Share</h2>

<form method="GET" action="shared.php">

<input type="hidden" name="album_id" value="<?= $album_id ?>">

<div class="photo-container">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($photo = mysqli_fetch_assoc($result)) {
        echo '
        <label class="photo-box">
            <input type="checkbox" name="photo_ids[]" value="'.$photo['photo_id'].'" class="photo-checkbox">
            <img src="'.$photo['photo_path'].'" class="photo">
        </label>';
    }
} else {
    echo "<p>No photos found in this album.</p>";
}
?>
</div>

<button type="submit" id="shareBtn" class="btn btn-success mt-4" disabled>Next</button>

</form>

<!-- Script Section -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

    function updateShareButton() {
    const count = document.querySelectorAll('.photo-checkbox:checked').length;
    document.getElementById('shareBtn').disabled = count === 0;
}

document.querySelectorAll('.photo-checkbox').forEach(cb => {
    cb.style.display = "block";
    cb.addEventListener("change", updateShareButton);
});

$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: "Select users",
        allowClear: true
    });

    const selectBtn = document.getElementById('selectBtn');
    const shareBtn = document.getElementById('shareBtn');
    const photoBoxes = document.querySelectorAll('.photo-box');
    const checkboxes = document.querySelectorAll('.photo-checkbox');

    function updateShareButton() {
        const photoChecked = document.querySelectorAll('.photo-checkbox:checked').length;
        const usersSelected = $('.select2').val()?.length > 0;
        shareBtn.disabled = !(photoChecked > 0 && usersSelected);
    }

    $('.select2').on('change', updateShareButton);

    selectBtn.addEventListener('click', function() {
        checkboxes.forEach(cb => {
            cb.style.display = "block";
        });
        selectBtn.style.display = "none";
        shareBtn.style.display = "inline-block";
    });

    photoBoxes.forEach(box => {
        box.addEventListener('click', () => {
            const cb = box.querySelector('.photo-checkbox');
            cb.checked = !cb.checked;
            updateShareButton();
        });
    });

});
</script>

</body>
</html>
