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

    $sql = "SELECT id, password_id, email_id FROM admin WHERE email_id = '$email_esc' LIMIT 1";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row['password_id']) { // Or use password_verify()
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['email'] = $row['email_id'];
            header("Location: ../admin_dashboard.php");
            exit;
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
