<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $college = $_POST['target_college'];
    $year = $_POST['target_year'];
    
    $file_path = null; 
    if (isset($_FILES['memo_file']) && $_FILES['memo_file']['error'] == 0) {
        $upload_dir = 'uploads/';
        $file_name = time() . '_' . basename($_FILES['memo_file']['name']);
        $target_file = $upload_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($file_type, ['pdf', 'jpg', 'jpeg', 'png'])) {
            if (move_uploaded_file($_FILES['memo_file']['tmp_name'], $target_file)) {
                $file_path = $file_name;
            }
        }
    }

    // Removed status from the INSERT query
    $admin_id = $_SESSION['admin_id'] ?? null;
    $sql = "INSERT INTO memos (title, target_college, target_year, file_path, admin_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $college, $year, $file_path, $admin_id]);

    header("Location: admin/dashboard.php?success=1");
    exit();
}
?>