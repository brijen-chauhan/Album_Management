<?php
session_start();
include("../INCLUDE/connection.php");

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];

// Fetch photos
$photos_sql = "SELECT * FROM photos WHERE user_id='$user_id'";
$photos_result = mysqli_query($con, $photos_sql);

// Fetch users
$users_sql = "SELECT user_id, full_name, email FROM user_master WHERE user_id!='$user_id'";
$users_result = mysqli_query($con, $users_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Photos</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- SELECT2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .photo-card {
            border: 1px solid #ddd;
            padding: 8px;
            border-radius: 6px;
            background: #fff;
            text-align: center;
        }
        .photo-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
