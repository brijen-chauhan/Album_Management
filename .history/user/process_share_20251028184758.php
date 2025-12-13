<?php
session_start();
include("../INCLUDE/connection.php");
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) { header("Location: user_login.php"); exit; }
$photo_ids = $_POST['selected_photos'] ?? [];
$share_to = $_POST['share_to'] ?? [];
if (!is_array($photo_ids) || !is_array($share_to)) { header("Location: view.php"); exit; }
$now = date('Y-m-d H:i:s');
$check = $con->prepare("SELECT id FROM shared_photos WHERE photo_id = ? AND shared_to = ?");
$ins = $con->prepare("INSERT INTO shared_photos (photo_id, shared_by, shared_to, shared_at) VALUES (?, ?, ?, ?)");
foreach ($photo_ids as $pid) {
    $pid = intval($pid);
    foreach ($share_to as $uid) {
        $uid = intval($uid);
        $check->bind_param("ii", $pid, $uid);
        $check->execute();
        $cr = $check->get_result();
        if ($cr->num_rows === 0) {
            $ins->bind_param("iiis", $pid, $user_id, $uid, $now);
            $ins->execute();
        }
    }
}
header("Location: view.php?shared=photos");
exit;
