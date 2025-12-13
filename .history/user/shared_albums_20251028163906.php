<?php
session_start();
include("../INCLUDE/connection.php");

$user_id = $_SESSION['user_id'];

$sql = "SELECT a.*
        FROM shared_albums sa
        JOIN albums a ON sa.album_id = a.album_id
        WHERE sa.shared_to = '$user_id'
        ORDER BY sa.shared_at DESC";

$result = mysqli_query($con, $sql);
?>

<h2>Albums Shared With You</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Album Name</th>
    <th>Created At</th>
    <th>Open</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['album_name'] ?></td>
    <td><?= $row['created_at'] ?></td>
    <td><a href="view_photos.php?album_id=<?= $row['album_id'] ?>">View</a></td>
</tr>
<?php } ?>
</table>
