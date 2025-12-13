<?php
session_start();
include("../INCLUDE/connection.php");

// Fetch photos of logged-in user
$user_id = $_SESSION['user_id'];
$photos_sql = "SELECT * FROM photos WHERE user_id='$user_id'";
$photos_result = mysqli_query($con, $photos_sql);

// Fetch all users except current user
$users_sql = "SELECT user_id, full_name FROM user_master WHERE user_id!='$user_id'";
$users_result = mysqli_query($con, $users_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Photos</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- SELECT2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .photo-box {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
        }
        img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <h3 class="mb-4 text-center">Share Photos</h3>

    <!-- Select Users -->
    <label class="form-label fw-bold">Select Users to Share</label>
    <select class="form-select select2-users" multiple name="selected_users[]" style="width:100%;">
        <?php while ($u = mysqli_fetch_assoc($users_result)) { ?>
            <option value="<?= $u['user_id'] ?>"><?= $u['full_name'] ?></option>
        <?php } ?>
    </select>

    <hr>

    <!-- Display Photos -->
    <form action="process_share.php" method="POST" id="shareForm">
        <div class="row g-3">
            <?php while ($row = mysqli_fetch_assoc($photos_result)) { ?>
                <div class="col-md-3">
                    <div class="photo-box">
                        <input type="checkbox" class="photo-check form-check-input mb-2" 
                            name="photo_ids[]" value="<?= $row['photo_id'] ?>">
                        <img src="../uploads/<?= $row['photo_filename'] ?>" alt="Photo">
                    </div>
                </div>
            <?php } ?>
        </div>

        <input type="hidden" id="selectedUsersInput" name="selected_users">
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary px-4" id="shareBtn" disabled>Share</button>
        </div>
    </form>

</div>

<script>
    // Initialize Select2
    $('.select2-users').select2({
        placeholder: "Select users"
    });

    function checkEnableButton() {
        const users = $('.select2-users').val();
        const photosChecked = $('.photo-check:checked').length > 0;

        if (users.length > 0 && photosChecked) {
            $('#shareBtn').prop('disabled', false);
        } else {
            $('#shareBtn').prop('disabled', true);
        }
    }

    // On change events
    $('.select2-users').on('change', checkEnableButton);
    $('.photo-check').on('change', checkEnableButton);

    // Before submit, send selected users as JSON
    $("#shareForm").on("submit", function() {
        const selectedUsers = $('.select2-users').val();
        $('#selectedUsersInput').val(JSON.stringify(selectedUsers));
    });
</script>

</body>
</html>
