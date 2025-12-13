<?php
session_start();
include("../INCLUDE/backbutton.php");
include("../INCLUDE/connection.php");
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) { header("Location: user_login.php"); exit; }
$sql = "SELECT sa.shared_at, a.id AS album_id, a.album_name, um.name AS shared_by_name, um.email AS shared_by_email
        FROM shared_albums sa
        JOIN albums a ON sa.album_id = a.id
        JOIN user_master um ON sa.shared_by = um.id
        WHERE sa.shared_to = ?
        ORDER BY sa.shared_at DESC";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Albums Shared With Me</title>
<style>
body{font-family:Arial, sans-serif;background:#f7f7f7;margin:0;padding:20px}
.container{max-width:1000px;margin:0 auto;background:#fff;padding:20px;border-radius:8px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border:1px solid #eee;text-align:left}
th{background:#f0f0f0}
</style>
</head>
<body>
<div class="container">
<h2>Albums Shared With You</h2>
<table>
<thead><tr><th>Album</th><th>Shared By</th><th>Email</th><th>Shared At</th></tr></thead>
<tbody>
<?php while($r = $res->fetch_assoc()){ ?>
<tr>
<td><?php echo htmlspecialchars($r['album_name'],ENT_QUOTES,'UTF-8'); ?></td>
<td><?php echo htmlspecialchars($r['shared_by_name'],ENT_QUOTES,'UTF-8'); ?></td>
<td><?php echo htmlspecialchars($r['shared_by_email'],ENT_QUOTES,'UTF-8'); ?></td>
<td><?php echo htmlspecialchars($r['shared_at'],ENT_QUOTES,'UTF-8'); ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</body>
</html>
