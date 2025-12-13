<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$conn = new mysqli($servername, $username, $password, $dbname);

if (isset($_POST['user_id'])) {
  $user_id = intval($_POST['user_id']);
  $status = intval($_POST['status']);
  $update_sql = "UPDATE user_master SET status = $status WHERE id = $user_id";
  $conn->query($update_sql);
  exit; 
}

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
      background-color: #f4f6f9;
      margin: 0;
      padding: 50px;
    }

    h2 {
      text-align: center;
      color: #222;
      margin-bottom: 40px;
    }

    table {
      width: 90%;
      margin: 0 auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
      overflow: hidden;
      table-layout: fixed;
    }

    th, td {
      padding: 14px 16px;
      text-align: left;
      border-bottom: 1px solid #ddd;
      word-wrap: break-word;
    }

    th {
      background-color: #007bff;
      color: white;
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: 0.5px;
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #eaf3ff;
      transition: background-color 0.3s;
    }

    td {
      font-size: 15px;
      color: #333;
    }

    .no-data {
      text-align: center;
      padding: 20px;
      font-size: 18px;
      color: #777;
    }

    
    table tr:first-child th:first-child {
      border-top-left-radius: 12px;
    }

    table tr:first-child th:last-child {
      border-top-right-radius: 12px;
    }

    table tr:last-child td:first-child {
      border-bottom-left-radius: 12px;
    }

    table tr:last-child td:last-child {
      border-bottom-right-radius: 12px;
    }
    input["checkbox"]{
        padding: auto;
        color: white;
        border: 1px solid black;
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
      <th>Status</th>
    </tr>
    </table>
    <script>
    document.querySelectorAll(".checkbox").forEach(checkbox => {
      checkbox.addEventListener("change", function() {
        const userId = this.getAttribute("data-id");
        const status = this.checked ? 1 : 0;

        fetch("", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `user_id=${userId}&status=${status}`
        });
      });
    });
  </script>
</body>
</html>
<?php

 if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
          $checked = $row['status'] ? 'checked' : '';
        echo"<table border='1' cellpadding='8'><tr>
        <td>".$row['name']."</td>
        <td>".$row['contact']."</td>
        <td>".$row['address']."</td>
        <td>".$row['gender']."</td>
        <td>".$row['email']."</td>
        <td>".$row['password']."</td>
        <td><input type='checkbox' class='checkbox' data-id='{$row['status']}' $checked></td>
        </tr></table>";
 }
 
}
else {
      echo "<tr><td colspan='0'>No users found</td></tr>";
    }
?>