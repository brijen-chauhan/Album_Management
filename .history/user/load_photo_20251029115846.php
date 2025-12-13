<?php
include("../INCLUDE/backbutton.php");
include("../INCLUDE/connection.php");

if (!isset($_GET['album_id'])) {
    die("No album ID provided.");
}

$album_id = $_GET['album_id'];
$user_id = $_SESSION['user_id']; 

// Fetch users to share with
$users = mysqli_query($con, 
    "SELECT id, name, email FROM user_master WHERE id != '$user_id'"
);

// Fetch photos of album
$sql = "SELECT * FROM photos WHERE album_id='$album_id'";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Share Photos</title>
<style>
    body {
        background-color: #f0f0f0;
        margin: 0;
        font-family: Arial, sans-serif;
    }
    .container {
        padding: 20px;
    }
    .photo-box {
        width: 150px;
        display: inline-block;
        margin: 10px;
        text-align: center;
    }
    .photo {
        width: 140px;
        height: 140px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid #aaa;
    }
    .photo-checkbox {
        display: none;
        margin-bottom: 5px;
    }
    #shareBtn:disabled {
        background-color: #aaa;
        cursor: not-allowed;
    }
    #shareBtn {
        background-color: green;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        margin-top: 10px;
    }
    #selectBtn {
        background-color: #333;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        margin-bottom: 15px;
    }
</style>
</head>

<body>

<div class="container">
<button id="selectBtn">Select</button>

<form action="share_photos.php" method="POST">

<!-- Keep track of album -->
<input type="hidden" name="album_id" value="<?php echo $album_id; ?>">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($photo = mysqli_fetch_assoc($result)) {
        echo '
        <div class="photo-box">
            <input type="checkbox" class="photo-checkbox" name="selected_photos[]" value="'.$photo['photo_id'].'">
            <img src="'.$photo['photo_path'].'" class="photo" alt="Photo">
        </div>';
    }
} else {
    echo "<p>No photos found.</p>";
}
?>

<br><br>

<label><strong>Select Users to Share With:</strong></label><br>
<select id="usersDropdown" name="users[]" multiple required style="padding:5px; width:200px;">
<?php
while($user = mysqli_fetch_assoc($users)){
    echo '<option value="'.$user['id'].'">'.$user['name'].' ('.$user['email'].')</option>';
}
?>
</select>

<br><br>
<button type="submit" id="shareBtn" disabled>Share</button>

</form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let selectMode = false;
    const selectBtn = document.getElementById("selectBtn");
    const checkboxes = document.querySelectorAll(".photo-checkbox");
    const shareBtn = document.getElementById("shareBtn");
    const usersDropdown = document.getElementById("usersDropdown");

    function validateShare() {
        const anyChecked = [...checkboxes].some(cb => cb.checked);
        const userSelected = usersDropdown.selectedOptions.length > 0;
        shareBtn.disabled = !(anyChecked && userSelected);
    }

    selectBtn.addEventListener("click", function () {
        selectMode = !selectMode;

        checkboxes.forEach(cb => {
            cb.style.display = selectMode ? "inline-block" : "none";
        });

        selectBtn.textContent = selectMode ? "Cancel" : "Select";
        validateShare();
    });

    checkboxes.forEach(cb => cb.addEventListener("change", validateShare));
    usersDropdown.addEventListener("change", validateShare);
});
</script>

</body>
</html>
