<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method Not Allowed');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    http_response_code(400);
    exit('Invalid memo ID.');
}

$stmt = $pdo->prepare('UPDATE memos SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = ?');
$stmt->execute([$id]);

if ($stmt->rowCount() !== 1) {
    $check = $pdo->prepare('SELECT id FROM memos WHERE id = ?');
    $check->execute([$id]);
    if (!$check->fetchColumn()) {
        http_response_code(404);
        exit('Memo not found.');
    }
}

header('Location: dashboard.php');
exit();
