<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// --- Database Connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "album_management";

$con = new mysqli($servername, $username, $password, $dbname);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// -----------------------------------------
//  ✅ AJAX REQUEST TO UPDATE USER STATUS
// -----------------------------------------
if (isset($_POST['user_id']) && isset($_POST['status'])) {

    $user_id = intval($_POST['user_id']);
    $status = intval($_POST['status']);

    $stmt = $con->prepare("UPDATE user_master SET status = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $user_id);

    echo $stmt->execute() ? "success" : "error";
    $stmt->close();
    exit;
}

// -----------------------------------------
//  FETCH ALL USERS
// -----------------------------------------
$sql = "SELECT * FROM user_master ORDER BY id DESC";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f7fb;
    margin: 0;
}

/* ---------------- NAVBAR ----------------- */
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
.nav-brand p {
    font-size: 1.4em;
    font-weight: bold;
    color: #5cb85c;
}
.logout-button {
    text-decoration: none;
    color: white;
    background-color: #ff4d4d;
    padding: 8px 15px;
    border-radius: 5px;
}

/* ---------------- SIDEBAR ----------------- */
.sidebar {
    position: fixed;
    top: 70px;
    left: 0;
    width: 230px;
    height: calc(100vh - 70px);
    background: antiquewhite;
    padding-top: 20px;
}
.sidebar h1 {
    text-align: center;
    font-size: 22px;
    margin-bottom: 10px;
}
.sidebar ul {
    list-style: none;
    padding: 0;
}
.sidebar ul li {
    margin: 10px 0;
}
.sidebar ul li a {
    color: black;
    padding: 12px 20px;
    display: block;
    text-decoration: none;
}

/* ---------------- TABLE ----------------- */
table {
    max-width: 100px;
    margin-left: 250px;
    margin-top: 120px;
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
    padding: 8px;
    border-bottom: 1px solid #ddd;
    border: #ddd 1px solid;
}
.status-toggle {
    transform: scale(1.3);
    cursor: pointer;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div class="nav-brand"><p>Admin Dashboard</p></div>
    <a href="admin_login.php" class="logout-button">Log Out</a>
</nav>

<!-- SIDEBAR -->
<div class="sidebar">
    <h1>Menu</h1>
    <ul>
        <li><a href="admin_dashbord.php">Dashboard</a></li>
        <li><a href="announcement.php">Announcement</a></li>
        <li><a href="manage_competition.php">Manage Competition</a></li>
    </ul>
</div>

<!-- MAIN USER TABLE -->
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Address</th>
        <th>Gender</th>
        <th>Password</th>
        <th>Allow Login</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['contact']); ?></td>
            <td><?= htmlspecialchars($row['address']); ?></td>
            <td><?= htmlspecialchars($row['gender']); ?></td>
            <td><?= htmlspecialchars($row['password']); ?></td>

            <td>
                <input type="checkbox"
                       class="status-toggle"
                       data-id="<?= $row['id']; ?>"
                       <?= $row['status'] == 1 ? 'checked' : ''; ?>>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="8" style="text-align:center;">No Users Found</td></tr>
    <?php endif; ?>
</table>

<script>
// -----------------------------------------
//  AJAX TOGGLE STATUS REQUEST
// -----------------------------------------
document.querySelectorAll(".status-toggle").forEach(chk => {
    chk.addEventListener("change", function() {

        const id = this.dataset.id;
        const status = this.checked ? 1 : 0;

        fetch("manage_user.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `user_id=${id}&status=${status}`
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("✅ User status updated!");
            } else {
                alert("❌ Error updating status");
            }
        });
    });
});
</script>

</body>
</html>
