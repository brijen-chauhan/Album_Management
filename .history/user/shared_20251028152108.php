<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

if (!isset($_GET['album_id'])) {
    die("Album not selected");
}

$album_id = $_GET['album_id'];
$user_id = $_SESSION['user_id'];

// Fetch photos
$photos = mysqli_query($con, "SELECT * FROM photos WHERE album_id='$album_id'");

// Fetch users (except current session user)
$users_result = mysqli_query($con, "SELECT user_id, full_name, email FROM user_master WHERE user_id != '$user_id'");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Photos to Share</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

<style>
.photo-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 20px;
}
.photo-box {
    position: relative;
    cursor: pointer;
}
.photo {
    width: 230px;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid transparent;
    transition: .2s;
}
.photo.selected {
    border-color: #0d6efd;
}
.photo-checkbox {
    position: absolute;
    top: 8px;
    left: 8px;
    width: 20px;
    height: 20px;
    display: none;
}
.select2-container--default .select2-selection--multiple {
    border: 1px solid #0d6efd;
    border-radius: 6px;
    min-height: 45px;
    padding: 6px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 3px 8px;
    border-radius: 5px;
}
.select2-container .select2-selection--multiple {
    min-height: 40px;
    border-radius: 6px;
    padding: 8px 6px;
}

</style>

</head>
<body class="container mt-4">

<h2>Select Photos to Share</h2>

<form method="POST" action="share_photos.php">

<input type="hidden" name="album_id" value="<?= $album_id ?>">

<div class="photo-container">
<?php
if (mysqli_num_rows($photos) > 0) {
    while ($pic = mysqli_fetch_assoc($photos)) { ?>
        <div class="photo-box">
            <input type="checkbox" name="selected_photos[]" value="<?= $pic['photo_id'] ?>" class="photo-checkbox">
            <img src="../<?= $pic['photo_path'] ?>" class="photo">
        </div>
<?php } } else { echo "<p>No photos found.</p>"; } ?>
</div>

<button type="button" id="selectBtn" class="btn btn-primary mt-3">Start Selecting</button>

<hr class="mt-4">

<h4>Select Users to Share With</h4>

<select class="form-select select2-users" name="share_to[]" multiple style="width: 50%;">
<?php while ($u = mysqli_fetch_assoc($users_result)) { ?>
    <option value="<?= $u['user_id'] ?>"><?= $u['full_name'] ?> (<?= $u['email'] ?>)</option>
<?php } ?>
</select>

<button type="submit" id="shareBtn" class="btn btn-success mt-3" disabled>Share Selected</button>

</form>

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $('.select2-users').select2({
    placeholder: "Select users",
    theme: "bootstrap-5"
});

$(document).ready(function () {

    $('.select2-users').select2({
        placeholder: "Select users",
        allowClear: true
    });

    const shareBtn = document.getElementById('shareBtn');

    function updateButton() {
        const photoChecked = document.querySelectorAll('.photo-checkbox:checked').length;
        const userSelected = $('.select2-users').val().length;
        shareBtn.disabled = !(photoChecked > 0 && userSelected > 0);
    }

    $('.select2-users').on('change', updateButton);

    document.getElementById('selectBtn').addEventListener('click', function() {
        document.querySelectorAll('.photo-checkbox').forEach(cb => cb.style.display = "block");
        this.style.display = "none";
    });

    document.querySelectorAll('.photo-box').forEach(box => {
        box.addEventListener('click', () => {
            const cb = box.querySelector('.photo-checkbox');
            const img = box.querySelector('.photo');
            cb.checked = !cb.checked;
            img.classList.toggle("selected", cb.checked);
            updateButton();
        });
    });
});
</script>

</body>
</html>
