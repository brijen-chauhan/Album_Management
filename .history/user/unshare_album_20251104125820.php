<?php
session_start();
include '../INCLUDE/connection.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['album_id']) || !isset($_POST['user_id'])) {
    header('Location: view.php');
    exit();
}

$owner_id = $_SESSION['user_id'];
$album_id = intval($_POST['album_id']);
$user_id = intval($_POST['user_id']);

// Verify that the current user is the owner of the album
$verify_sql = "SELECT album_id FROM albums WHERE album_id = ? AND user_id = ?";
$verify_stmt = mysqli_prepare($con, $verify_sql);
mysqli_stmt_bind_param($verify_stmt, "ii", $album_id, $owner_id);
mysqli_stmt_execute($verify_stmt);
$verify_result = mysqli_stmt_get_result($verify_stmt);

if (mysqli_num_rows($verify_result) == 0) {
    $_SESSION['error_message'] = "You don't have permission to unshare this album.";
    header('Location: view.php');
    exit();
}

// Delete the album share
$delete_album_sql = "DELETE FROM album_shares WHERE album_id = ? AND owner_id = ? AND shared_with_user_id = ?";
$delete_album_stmt = mysqli_prepare($con, $delete_album_sql);
mysqli_stmt_bind_param($delete_album_stmt, "iii", $album_id, $owner_id, $user_id);
$album_deleted = mysqli_stmt_execute($delete_album_stmt);

// Also delete any individual photo shares from this album to this user
$delete_photos_sql = "DELETE FROM photo_shares WHERE album_id = ? AND owner_id = ? AND shared_with_user_id = ?";
$delete_photos_stmt = mysqli_prepare($con, $delete_photos_sql);
mysqli_stmt_bind_param($delete_photos_stmt, "iii", $album_id, $owner_id, $user_id);
$photos_deleted = mysqli_stmt_execute($delete_photos_stmt);

if ($album_deleted) {
    $_SESSION['success_message'] = "Access removed successfully!";
} else {
    $_SESSION['error_message'] = "Failed to remove access. Please try again.";
}

mysqli_stmt_close($verify_stmt);
mysqli_stmt_close($delete_album_stmt);
mysqli_stmt_close($delete_photos_stmt);
mysqli_close($con);

// Redirect back to share page
header('Location: share_album.php?album_id=' . $album_id);
exit();
?><?php


