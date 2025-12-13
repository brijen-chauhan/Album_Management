<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../INCLUDE/connection.php';  // DB Connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users</title>

<link rel="stylesheet" href="admin_dashbord.css">

<style>
/* Table Design */
table {
    width: 76%;
    margin: 120px auto 0 auto;
    margin-left: 300px;
    margin-top: -35px;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-radius: 10px;
}
th {
    background: #007bff;
    color: white;
    padding: 12px;
    text-transform: uppercase;
    border-radius: 5px;
}
td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    border: #ddd 1px solid;
}
button {
    padding: 6px 12px;
    background: red;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.sidebar {
  position: fixed;
  top: 70px;
  left: 0;
  width: 230px;
  height: calc(100vh - 70px);
  background: antiquewhite;
  padding-top: 20px;
  box-shadow: 2px 0 6px rgba(0,0,0,0.05);
}

.sidebar h1 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 22px;
  border-bottom: 1px solid rgba(255,255,255,0.2);
  padding-bottom: 10px;
}
.sidebar ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.sidebar ul li {
  margin: 10px 0;
}
.sidebar ul li a {
  color: black;
  text-decoration: none;
  padding: 12px 20px;
  display: block;
  transition: 0.3s;
  font-size: 16px;

}

.sidebar ul li a:hover {
  background-color: #1abc9c;
  border-radius: 4px;
}

.main-content {
    margin-left: 220px;
    min-height: 15vh;
}

        nav {
  position: fixed;
  top: 0;
  left: 0;
  width: 95%;
  height: 70px;
  background: antiquewhite;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 40px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  z-index: 1000;
}
.nav-brand {
    display: flex;
    align-items: center;
}

.nav-brand p {
    font-size: 1.4em;
    font-weight: bold;
    margin: 0;
    color: #5cb85c;
}

.logout-button {
    text-decoration: none;
    color: white;
    background-color: #ff4d4d;
    padding: 8px 15px;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.logout-button:hover {
    background-color: #cc0000;
}

</style>
</head>
<body>
 <div class="main-content">
        <nav>
            <div class="nav-brand">
                <p>Admin Dashboard</p>
            </div>
            <a href="admin_login.php" class="logout-button">Log Out</a>
        </nav>
 </div>
 <div class="sidebar">
        <h1>Menu</h1>
        <ul>
         <li><a href="announcement.php">Announcement</a>
         <li><a href="manage_competition.php">manage_compitation</a>
         <li><a href="manage_user.php">manage_user</a>
        </ul>
</div>
<!-- PAGE CONTENT -->
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Total Albums</th>
        <th>Shared With Others</th>
        <th>Action</th>
    </tr>

<?php
// Fetch users
$userQuery = "SELECT * FROM user_master";
$userResult = $con->query($userQuery);

while ($user = $userResult->fetch_assoc()) {

    $userID = $user['id'];

    // Total albums
    $albumR = $con->query("SELECT COUNT(*) AS total FROM albums WHERE user_id = $userID")
                 ->fetch_assoc();
    $totalAlbums = $albumR['total'];

    // Shared albums
    $sharedR = $con->query("SELECT COUNT(*) AS shared FROM album_shares WHERE owner_id = $userID")
                 ->fetch_assoc();
    $sharedAlbums = $sharedR['shared'];

    echo "
    <tr>
        <td>{$user['id']}</td>
        <td>{$user['name']}</td>
        <td>{$user['contact']}</td>
        <td>{$user['email']}</td>
        <td>$totalAlbums</td>
        <td>$sharedAlbums</td>
        <td>
            <form action='delete_user.php' method='POST' onsubmit='return confirm(\"Delete this user?\")'>
                <input type='hidden' name='user_id' value='$userID'>
                <button type='submit'>Delete</button>
            </form>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>
