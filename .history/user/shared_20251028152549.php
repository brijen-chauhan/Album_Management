<?php
session_start();
include("../INCLUDE/connection.php");

$user_id = $_SESSION['user_id'];

// Fetch photos
$photos_sql = "SELECT * FROM photos WHERE user_id='$user_id'";
$photos_result = mysqli_query($con, $photos_sql);

// Fetch users
$users_sql = "SELECT user_id, full_name, email FROM user_master WHERE user_id!='$user_id'";
$users_result = mysqli_query($con, $users_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Photos</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <style>
        .photo-card {
            border: 1px solid #ddd;
            padding: 8px;
            border-radius: 6px;
            background: #fff;
            text-align: center;
        }
        .photo-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-4">

    <h3 class="mb-4 text-center">Share Photos</h3>

    <!-- Select2 Users -->
    <label class="fw-bold">Select Users to Share</label>
    <select class="form-select select2-users" multiple style="width: 100%;">
        <?php while ($u = mysqli_fetch_assoc($users_result)) { ?>
            <option value="<?= $u['user_id'] ?>">
                <?= $u['full_name'] ?> (<?= $u['email'] ?>)
            </option>
        <?php } ?>
    </select>

    <hr>

    <form action="process_share.php" method="POST" id="shareForm">
        
        <!-- Photo List -->
        <div class="row g-3">
            <?php while ($row = mysqli_fetch_assoc($photos_result)) { ?>
                <div class="col-md-3">
                    <div class="photo-card">
                        <input type="checkbox" 
                               name="photo_ids[]" 
                               class="form-check-input mb-2 photo-check"
                               value="<?= $row['photo_id'] ?>">
                        <img src="../uploads/<?= $row['photo_filename'] ?>" alt="">
                    </div>
                </div>
            <?php } ?>
        </div>

        <input type="hidden" id="selectedUsersInput" name="selected_users">

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success px-4" id="shareBtn" disabled>Share Selected</button>
        </div>
    </form>

</div>

<script>
    $('.select2-users').select2({
        placeholder: "Select users"
    });

    function checkEnable() {
        const u = $('.select2-users').val();
        const p = $('.photo-check:checked').length > 0;

        $('#shareBtn').prop('disabled', !(u.length > 0 && p));
    }

    $('.select2-users').on('change', checkEnable);
    $('.photo-check').on('change', checkEnable);

    $("#shareForm").on("submit", function() {
        const selectedUsers = $('.select2-users').val();
        $("#selectedUsersInput").val(JSON.stringify(selectedUsers));
    });
</script>

</body>
</html>
