<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$conn = new mysqli($servername, $username, $password, $dbname);

$sql = "SELECT * FROM user_master";
$result = $conn->query($sql);
?>