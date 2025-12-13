<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../INCLUDE/connection.php';

if (isset($_POST['user_id'])) {
    $userID = intval($_POST['user_id']);

    // Delete shares where user is owner
    $con->query("DELETE FROM album_shares WHERE owner_id = $userID");

    // Delete shares where user is shared_with
    $con->query("DELETE FROM album_shares WHERE shared_with_user_id = $userID");

    // Delete albums
    $con->query("DELETE FROM albums WHERE user_id = $userID");

    // Delete user
    $con->query("DELETE FROM user_master WHERE id = $userID");

    header("Location: admin_dashbord.php?msg=deleted");
    exit();
}
?>
