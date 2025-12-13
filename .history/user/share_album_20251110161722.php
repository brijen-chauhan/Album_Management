<?php
session_start();
include 'config.php';          // database connection
include 'send_mail.php';       // PHPMailer function

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$user_name = $_SESSION['name'];
$success_count = 0;
$error_count = 0;

// When user submits the share form
if (isset($_POST['share_album'])) {
    $album_id = $_POST['album_id'];
    $share_with = $_POST['share_with']; // array of user IDs

    // Get album name
    $album_sql = "SELECT album_name FROM album_master WHERE id = ?";
    $stmt = mysqli_prepare($con, $album_sql);
    mysqli_stmt_bind_param($stmt, "i", $album_id);
    mysqli_stmt_execute($stmt);
    $album_result = mysqli_stmt_get_result($stmt);
    $album = mysqli_fetch_assoc($album_result);
    $albumName = $album['album_name'];
    mysqli_stmt_close($stmt);

    foreach ($share_with as $share_user_id) {
        // Insert into album_shares table
        $insert_sql = "INSERT INTO album_shares (album_id, shared_by, shared_with) VALUES (?, ?, ?)";
        $insert_stmt = mysqli_prepare($con, $insert_sql);
        mysqli_stmt_bind_param($insert_stmt, "iii", $album_id, $user_id, $share_user_id);

        if (mysqli_stmt_execute($insert_stmt)) {
            $success_count++;

            // Get receiver details
            $receiver_sql = "SELECT name, email FROM user_master WHERE id = ?";
            $receiver_stmt = mysqli_prepare($con, $receiver_sql);
            mysqli_stmt_bind_param($receiver_stmt, "i", $share_user_id);
            mysqli_stmt_execute($receiver_stmt);
            $receiver_result = mysqli_stmt_get_result($receiver_stmt);
            $receiver = mysqli_fetch_assoc($receiver_result);
            mysqli_stmt_close($receiver_stmt);

            // Send email notification
            sendNotification($receiver['email'], $receiver['name'], $albumName, $user_name);
        } else {
            $error_count++;
        }

        mysqli_stmt_close($insert_stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Share Album</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Share Album</h2>

    <?php if (isset($_POST['share_album'])): ?>
        <p>
            ✅ Successfully shared with <?= $success_count ?> user(s).
            <?php if ($error_count > 0): ?>
                ❌ Failed for <?= $error_count ?> user(s).
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <form action="" method="post">
        <label for="album_id">Select Album:</label>
        <select name="album_id" id="album_id" required>
            <?php
            $album_query = "SELECT id, album_name FROM album_master WHERE created_by = ?";
            $stmt = mysqli_prepare($con, $album_query);
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $album_result = mysqli_stmt_get_result($stmt);
            while ($album = mysqli_fetch_assoc($album_result)) {
                echo "<option value='{$album['id']}'>{$album['album_name']}</option>";
            }
            mysqli_stmt_close($stmt);
            ?>
        </select>

        <br><br>

        <label for="share_with">Share With:</label><br>
        <?php
        $user_query = "SELECT id, name FROM user_master WHERE id != ?";
        $stmt = mysqli_prepare($con, $user_query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $user_result = mysqli_stmt_get_result($stmt);
        while ($user = mysqli_fetch_assoc($user_result)) {
            echo "<label><input type='checkbox' name='share_with[]' value='{$user['id']}'> {$user['name']}</label><br>";
        }
        mysqli_stmt_close($stmt);
        ?>

        <br>
        <button type="submit" name="share_album">Share Album</button>
    </form>
</body>
</html>
