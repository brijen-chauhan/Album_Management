<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$conn = new mysqli($servername, $username, $password, $dbname);

$sql = "SELECT * FROM user_master";
$result = $conn->query($sql);

<!DOCTYPE html>
<html>
<head>
  <title>Registered Users</title>
</head>
<body>
  <h2>Registered Users</h2>
  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>contact</th>
      <th>address</th>
      <th>gender</th>
      <th>email</th>
      <th>Password</th>
    </tr>
    </body>
    </html>
?>