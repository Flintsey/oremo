<?php
session_start();
require 'config/db.php';
require 'config/memo_effect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $redirectWithError = static function (string $message): void {
        header('Location: admin/dashboard.php?error=' . rawurlencode($message));
        exit();
    };

    try {
        $effect = memoEffectFieldsFromInput($_POST);
    } catch (InvalidArgumentException $exception) {
        $redirectWithError($exception->getMessage());
    }

    $title = $_POST['title'] ?? '';
    $college = $_POST['target_college'] ?? 'All';
    $year = $_POST['target_year'] ?? 'All';
    $descriptionInput = $_POST['description'] ?? '';
    if (!is_string($descriptionInput)) {
        $redirectWithError('Description must be text.');
    }
    $description = trim($descriptionInput);
    
    $file_path = null;
    $uploadedFile = $_FILES['memo_file'] ?? null;
    $uploadError = is_array($uploadedFile) ? ($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) : UPLOAD_ERR_NO_FILE;
    if ($uploadError !== UPLOAD_ERR_NO_FILE) {
        if ($uploadError !== UPLOAD_ERR_OK) {
            $redirectWithError('The selected file could not be uploaded. Please try again.');
        }
        if (!is_string($uploadedFile['name'] ?? null) || !is_string($uploadedFile['tmp_name'] ?? null)) {
            $redirectWithError('The selected file upload is invalid.');
        }

        $fileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
        if (!in_array($fileType, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
            $redirectWithError('Only PDF and image files are allowed.');
        }

        $uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
        if (!is_dir($uploadDirectory) && !@mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            $redirectWithError('The upload directory could not be created.');
        }
        if (!is_writable($uploadDirectory)) {
            $redirectWithError('The upload directory is not writable.');
        }

        $fileName = time() . '_' . basename($uploadedFile['name']);
        $targetFile = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
        if (!@move_uploaded_file($uploadedFile['tmp_name'], $targetFile)) {
            $redirectWithError('The selected file could not be saved.');
        }

        $file_path = $fileName;
    }

    $admin_id = $_SESSION['admin_id'] ?? null;
    $sql = "INSERT INTO memos (title, description, target_college, target_year, file_path, admin_id, effect_type, effect_start, effect_end, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $title,
        $description,
        $college,
        $year,
        $file_path,
        $admin_id,
        $effect['effect_type'],
        $effect['effect_start'],
        $effect['effect_end'],
    ]);

    header("Location: admin/dashboard.php?success=1");
    exit();
}
?>