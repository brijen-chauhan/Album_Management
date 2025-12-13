<?php
session_start();

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header("Location: user_login.php");
    exit;
}

// Set the session user_id (or you can get it from URL if you want)
$id = $_SESSION['user_id'];

// Redirect to the registration page with prefill
header("Location: user_registration.php?id=$id");
exit;
?>
