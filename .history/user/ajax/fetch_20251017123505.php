<?php
session_start();

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "Album_Management";

$con = mysqli_connect($servername, $dbuser, $dbpass, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $email_esc = mysqli_real_escape_string($con, $email);

    // Fetch user including status
    $sql = "SELECT id, password, email, status FROM user_master WHERE email = '$email_esc' LIMIT 1";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Check password
        if ($password === $row['password']) {

            // ✅ Check admin status
            if ((int)$row['status'] === 1) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_email'] = $row['email'];

                // Redirect to user dashboard
                header("Location: ../user_dashbord.php");
                exit;
            } else {
                // User is blocked by admin
                echo "<script>alert('❌ Login blocked by admin.'); window.history.back();</script>";
                exit;
            }

        } else {
            echo "<script>alert('Invalid email or password.'); window.history.back();</script>";
        }

    } else {
        echo "<script>alert('Invalid email or password.'); window.history.back();</script>";
    }

    if ($result) mysqli_free_result($result);
}

mysqli_close($con);
?>
