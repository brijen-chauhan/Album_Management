<?php
session_start();
include 'connection.php';          // database connection
include 'send_mail.php';       // include PHPMailer email function

// 🔒 Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id   = $_SESSION['id'];
$user_name = $_SESSION['name'];
$success_count = 0;
$error_count   = 0;

// 📨 When user submits the share form
if (isset($_POST['share_album'])) {
    $album_id   = $_POST['album_id'];
    $share_with = $_POST['share_with']; // array of user IDs

    // ✅ Fetch album name
    $album_sql = "SELECT album_name FROM album_master WHERE id = ?";
    $stmt = mysqli_prepare($con, $album_sql);
    mysqli_stmt_bind_param($stmt, "i", $album_id);
    mysqli_stmt_execute($stmt);
    $album_result = mysqli_stmt_get_result($stmt);
    $album = mysqli_fetch_assoc($album_result);
    $albumName = $album['album_name'];
    mysqli_stmt_close($stmt);

    // 🔁 Loop through selected users
    foreach ($share_with as $share_user_id) {
        // 1️⃣ Insert sharing record
        $insert_sql = "INSERT INTO album_shares (album_id, shared_by, shared_with) VALUES (?, ?, ?)";
        $insert_stmt = mysqli_prepare($con, $insert_sql);
        mysqli_stmt_bind_param($insert_stmt, "iii", $album_id, $user_id, $share_user_id);

        if (mysqli_stmt_execute($insert_stmt)) {
            $success_count++;

            // 2️⃣ Get receiver info
            $receiver_sql = "SELECT name, email FROM user_master WHERE id = ?";
            $receiver_stmt = mysqli_prepare($con, $receiver_sql);
            mysqli_stmt_bind_param($receiver_stmt, "i", $share_user_id);
            mysqli_stmt_execute($receiver_stmt);
            $receiver_result = mysqli_stmt_get_result($receiver_stmt);
            $receiver = mysqli_fetch_assoc($receiver_result);
            mysqli_stmt_close($receiver_stmt);

            // 3️⃣ Send email notification
            $album_link = "http://localhost/Album_Management/view_album.php?id=" . $album_id;
            sendNotification($receiver['email'], $receiver['name'], $albumName, $user_name, $album_link);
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
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            color: #333;
            padding: 40px;
        }
        h2 {
            text-align: center;
            color: #222;
        }
        form {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            max-width: 500px;
            margin: 20px auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        select, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: #007bff;
            color: white;
            cursor: pointer;
            border: none;
        }
        button:hover {
            background: #0056b3;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        .message {
            text-align: center;
            margin-bottom: 15px;
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<h2>📸 Share Your Album</h2>

<?php if (isset($_POST['share_album'])): ?>
    <div class="message">
        ✅ Successfully shared with <?= $success_count ?> user(s).
        <?php if ($error_count > 0): ?>
            <span class="error">❌ Failed for <?= $error_count ?> user(s).</span>
        <?php endif; ?>
    </div>
<?php endif; ?>

<form method="post">
    <label for="album_id">Select Album:</label>
    <select name="album_id" id="album_id" required>
        <option value="">-- Select an Album --</option>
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

    <label>Share With:</label>
    <?php
    $user_query = "SELECT id, name FROM user_master WHERE id != ?";
    $stmt = mysqli_prepare($con, $user_query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $user_result = mysqli_stmt_get_result($stmt);
    while ($user = mysqli_fetch_assoc($user_result)) {
        echo "<label><input type='checkbox' name='share_with[]' value='{$user['id']}'> {$user['name']}</label>";
    }
    mysqli_stmt_close($stmt);
    ?>

    <button type="submit" name="share_album">Share Album</button>
</form>

</body>
</html>
