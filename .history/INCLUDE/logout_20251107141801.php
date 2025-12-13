<?php
session_start();

$user_id = $_SESSION['user_id'] ?? null;

$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0, private, no-transform");
header("Pragma: no-cache");
header("Expires: 0");
header("X-UA-Compatible: IE=edge");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");

session_start();
$_SESSION['logged_out'] = true;
if($_SESSION['user_type'] = 'student'){
header("Location: ../STUDENT/student_login_page.php");
exit();
}
?>