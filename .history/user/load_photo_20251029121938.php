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
        text-align: center;
    }

    .container {
        padding: 20px;
    }

    .photo-box {
        width: 150px;
        display: inline-block;
        margin: 10px;
        text-align: center;
        vertical-align: top;
    }
    .photo {
        width: 140px;
        height: 140px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid #aaa;
        display: block;
        margin: 0 auto;
    }
    .photo-checkbox {
    display: none;
    margin-bottom: 8px;
    width: 20px;
    height: 20px;
    cursor: pointer;
    transform: scale(1.5);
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
        font-size: 16px;
    }
    #selectBtn {
        background-color: #333;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        margin-bottom: 15px;
        font-size: 16px;
    }

    table {
        margin: 20px auto;
        width: 50%;
        background: white;
        border-collapse: collapse;
    }
    table th, table td {
        padding: 10px;
        border: 1px solid #ccc;
    }
    
    .user-checkbox {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }
</style>
</head>

<body>

<div class="container">

<button type="button" id="selectBtn">Select</button>

<form action="share_photos.php" method="POST">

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

<br><br><br>

<label><strong>Select Users to Share With:</strong></label>

<table>
    <tr>
        <th>User Name</th>
        <th>Email</th>
        <th>Select</th>
    </tr>

    <?php while($user = mysqli_fetch_assoc($users)) { ?>
    <tr>
        <td><?php echo $user['name']; ?></td>
        <td><?php echo $user['email']; ?></td>
        <td style="text-align:center;">
            <input type="checkbox" class="user-checkbox" name="users[]" value="<?php echo $user['id']; ?>">
        </td>
    </tr>
    <?php } ?>

</table>

<br>


</form>
<button type="submit" id="shareBtn">Share</button>
</div>




<script>
window.onload = function() {
    let selectMode = false;
    const selectBtn = document.getElementById("selectBtn");
    const checkboxes = document.querySelectorAll(".photo-checkbox");
    const userCheckboxes = document.querySelectorAll(".user-checkbox");
    const shareBtn = document.getElementById("shareBtn");

    console.log("Checkboxes found:", checkboxes.length); // Debug

    selectBtn.onclick = function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        selectMode = !selectMode;
        
        for(let i = 0; i < checkboxes.length; i++) {
            if(selectMode) {
                checkboxes[i].style.display = "block";
            } else {
                checkboxes[i].style.display = "none";
                checkboxes[i].checked = false;
            }
        }
        
        selectBtn.textContent = selectMode ? "Cancel" : "Select";
        validateShare();
    };

    function validateShare() {
        let photoChecked = false;
        let userChecked = false;
        
        for(let i = 0; i < checkboxes.length; i++) {
            if(checkboxes[i].checked) photoChecked = true;
        }
        
        for(let i = 0; i < userCheckboxes.length; i++) {
            if(userCheckboxes[i].checked) userChecked = true;
        }
        
        shareBtn.disabled = !(photoChecked && userChecked);
    }

    for(let i = 0; i < checkboxes.length; i++) {
        checkboxes[i].onchange = validateShare;
    }
    
    for(let i = 0; i < userCheckboxes.length; i++) {
        userCheckboxes[i].onchange = validateShare;
    }
    
    validateShare();
};

</script>

</body>
</html>