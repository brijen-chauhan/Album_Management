<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../INCLUDE/connection.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $competition_id = $_POST['competition_id'] ?? 0;
    $user_name = $_POST['user_name'] ?? '';
    $user_id = $_SESSION['user_id'] ?? 0;

    // Folder path (from project root)
    $upload_dir = "../uploads/";

    // Create uploads folder if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // File handling
    $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
    $targetFilePath = $upload_dir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $allowTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($fileType, $allowTypes)) {
        die("❌ Invalid file type.");
    }

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFilePath)) {
        // ✅ Save relative path (from project root)
        $photo_path = "uploads/" . $fileName;

        $stmt = $con->prepare("INSERT INTO competition_entries (competition_id, user_id, user_name, photo_path, uploaded_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("iiss", $competition_id, $user_id, $user_name, $photo_path);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Photo uploaded successfully!'); window.location.href='competition.php';</script>";
        } else {
            die('Database Error: ' . $stmt->error);
        }
    } else {
        die('❌ File upload failed. Check permissions on uploads/ folder.');
    }
} else {
    die('Invalid request.');
}
?>
