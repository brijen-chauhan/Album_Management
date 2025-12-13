<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$id = $_SESSION['user_id'];

header("Location: user_registration.php?id=$id");
exit;
?>
