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
#selectBtn,
#shareBtn {
margin-left: 10px;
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

select{
    margin-left: 10px;
    margin-top: 20px;
    padding: 10px 25px;
    border: none;
    background: #2196F3;
    color: white;
    border-radius: 8px;
    font-size: 16px;
}
.share-table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background: #fff;
    font-size: 15px;
}

.share-table th,
.share-table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

.share-table th {
    background: #efefef;
    font-weight: bold;
    color: #333;
}

.user-checkbox {
    transform: scale(1.2);
    cursor: pointer;
    color: #2196F3;
}

</style>

</head>
<body>

<form method="POST" action="share_photos.php">
<input type="hidden" name="album_id" value="<?php echo $album_id; ?>">

<div class="photo-container">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($photo = mysqli_fetch_assoc($result)) {
        echo '
        <div class="photo-box">
            <input type="checkbox" name="selected_photos[]" value="'.$photo['photo_id'].'" class="photo-checkbox">
            <img src="'.$root.$photo['photo_path'].'" class="photo">
        </div>';
    }
} else {
    echo "<p>No photos found in this album.</p>";
}
?>

</div>

<button type="button" id="selectBtn">Select</button>
<h3 style="margin-top: 30px;">Select users to share with:</h3>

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
        $logged_in = $_SESSION['user_id'];
        $users = mysqli_query($con, "SELECT id, name, email FROM user_master WHERE id != '$logged_in'");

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
(function() {
    function updateShareButton() {
        const shareBtn = document.getElementById('shareBtn');
        const photoChecked = document.querySelectorAll('.photo-checkbox:checked').length;
        const userChecked = document.querySelectorAll('input[name="share_to[]"]:checked').length;
        
        if (shareBtn) {
            shareBtn.disabled = !(photoChecked > 0 && userChecked > 0);
        }
    }

    // This function encapsulates all the setup logic
    function initPhotoSharing() {
        const selectBtn = document.getElementById('selectBtn');
        const photoBoxes = document.querySelectorAll('.photo-box');
        const checkboxes = document.querySelectorAll('.photo-checkbox');
        const userCheckboxes = document.querySelectorAll('input[name="share_to[]"]');
        const shareTable = document.querySelector('.share-table'); 
        
        // Hide checkboxes initially if the 'Select' button is used
        checkboxes.forEach(cb => cb.style.display = 'none');
        if (shareTable) {
            shareTable.style.display = 'none';
        }

        if (selectBtn) {
            selectBtn.addEventListener('click', () => {
                checkboxes.forEach(cb => cb.style.display = 'inline-block');
                if (shareTable) {
                    shareTable.style.display = 'table';
                }
                document.getElementById('shareBtn').style.display = 'inline-block';
                selectBtn.style.display = 'none';
            });
        }
        
        // Attach event listeners to user checkboxes
        userCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateShareButton);
        });
        
        // Attach event listeners to photo checkboxes
        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateShareButton);
        });

        // Toggle checkbox when the whole photo-box is clicked
        photoBoxes.forEach(box => {
            box.addEventListener('click', () => {
                const cb = box.querySelector('.photo-checkbox');
                if (cb) {
                    // Stop propagation if the click handler is on the box itself
                    // and we don't want to conflict with the checkbox click.
                    // However, since we are toggling, we just need to ensure the state updates.
                    cb.checked = !cb.checked;
                    updateShareButton();
                }
            });
        });
    }

    // Call the initialization function immediately
    initPhotoSharing();
})();
</script>
</body>
</html>
