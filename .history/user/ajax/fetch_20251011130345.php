<?php
session_start();


$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "Album_Management";

$con = mysqli_connect($servername, $dbuser, $dbpass, $dbname);
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $email_esc = mysqli_real_escape_string($con, $email);

    $sql = "SELECT id, password, name FROM user_master WHERE email = '$email_esc' LIMIT 1";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row['password']) {
            // login success
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_email'] = $email;
            $_SESSION['user_password'] = $row['name'] ?? '';

            // redirect to protected page
            header("Location: ../user_registration.php");
            exit;
        } else {
            // wrong password
            echo "Invalid email or password.";
        }
    } else {
        // email not found
        echo "Invalid email or password.";
    }

    if ($result) mysqli_free_result($result);
}

mysqli_close($con);
?>
