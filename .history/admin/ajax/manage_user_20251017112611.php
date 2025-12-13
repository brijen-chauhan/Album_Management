<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$conn = new mysqli($servername, $username, $password, $dbname);

$sql = "SELECT * FROM user_master";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 40px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    table {
      width: 80%;
      margin: auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      text-align: center;
    }

    th {
      background-color: #007bff;
      color: white;
      text-transform: uppercase;
      letter-spacing: 0.03em;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    tr:hover {
      background-color: #e9f3ff;
    }

    td {
      color: #333;
    }

    .no-data {
      text-align: center;
      color: #777;
      font-size: 18px;
      padding: 20px;
    }
    </style>
  <h2>Registered Users</h2>
  <table border="1" cellpadding="10">
    <tr>
      <th>Name</th>
      <th>contact</th>
      <th>address</th>
      <th>gender</th>
      <th>email</th>
      <th>Password</th>
    </tr>
    </table>
</body>
</html>
<?php

 if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo"<table border='1' cellpadding='8'><tr>
        <td>".$row['name']."</td>
        <td>".$row['contact']."</td>
        <td>".$row['address']."</td>
        <td>".$row['gender']."</td>
        <td>".$row['email']."</td>
        <td>".$row['password']."</td>
        </tr></table>";
 }
 
}
else {
      echo "<tr><td colspan='0'>No users found</td></tr>";
    }
?>