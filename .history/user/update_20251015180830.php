<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "UPDATE user_master SET name='$name', email='$email', password='$password' WHERE id=$id";

    if (mysqli_query($con, $sql)) {
        echo "Record updated successfully.";
        header("Location: user_registration.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>
