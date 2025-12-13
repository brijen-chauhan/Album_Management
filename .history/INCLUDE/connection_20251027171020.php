<?php
    session_start();
    $con = mysqli_connect("localhost", "root", "", "Album_Management");
    global $con;
    $admin="http://localhost/Album_Management/admin/";
    $user="http://localhost/Album_Management/user/";
    $root= "http://localhost/Album_Management/user/";
?>