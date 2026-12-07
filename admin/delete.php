<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Get the file path so we can delete the physical file
    $stmt = $pdo->prepare("SELECT file_path FROM memos WHERE id = ?");
    $stmt->execute([$id]);
    $memo = $stmt->fetch();

    // If a file exists, delete it from the uploads folder
    if ($memo && !empty($memo['file_path'])) {
        $file_to_delete = '../uploads/' . $memo['file_path'];
        if (file_exists($file_to_delete)) {
            unlink($file_to_delete);
        }
    }

    // 2. Delete the record from the database
    $stmt = $pdo->prepare("DELETE FROM memos WHERE id = ?");
    $stmt->execute([$id]);
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit();
?>