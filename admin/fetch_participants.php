<?php
include '../INCLUDE/connection.php';

if (!isset($_GET['competition_id'])) {
    echo "Invalid request.";
    exit;
}

$competition_id = intval($_GET['competition_id']);
$query = "SELECT * FROM competition_entries WHERE competition_id = $competition_id ORDER BY uploaded_at DESC";
$result = $con->query($query);

if ($result->num_rows > 0) {
    echo "<div class='photo-grid' style='display:flex;flex-wrap:wrap;gap:15px;'>";
    while ($row = $result->fetch_assoc()) {
        echo "
        <div class='photo-card' style='width:200px;background:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);padding:10px;text-align:center;'>
            <img src='../" . htmlspecialchars($row['photo_path']) . "' 
                 alt='Photo' 
                 style='width:100%;height:150px;object-fit:cover;border-radius:5px;margin-bottom:8px;'>
            <p><b>User:</b> " . htmlspecialchars($row['user_name']) . "</p>
            <p><b>Date:</b> " . htmlspecialchars($row['uploaded_at']) . "</p>
        </div>";
    }
    echo "</div>";
} else {
    echo "<p>No participants yet for this competition.</p>";
}
?>
