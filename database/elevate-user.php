<?php
require_once 'connectdb.php';
session_start();

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

$db = getDatabaseConnection();

// Check if user is admin
$stmt = $db->prepare('SELECT is_admin FROM users WHERE id_ = ?');
$stmt->execute([$_SESSION['id']]);
$user = $stmt->fetch();
if (!$user || $user['is_admin'] != 1) {
    echo json_encode(['success' => false, 'error' => 'Not authorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['username'])) {
    $stmt = $db->prepare('UPDATE users SET is_admin = 1 WHERE username_ = ?');
    $stmt->execute([trim($_POST['username'])]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
}
?>