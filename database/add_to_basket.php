<?php
session_start();
require_once 'connectdb.php';

if (!isset($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

$userId = $_SESSION['id'];
$serviceId = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;

if ($serviceId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid service ID']);
    exit();
}

$db = getDatabaseConnection();

// Check if the service is already in the basket
$stmt = $db->prepare('SELECT id, quantity FROM basket WHERE user_id = ? AND service_id = ?');
$stmt->execute([$userId, $serviceId]);
$basketItem = $stmt->fetch(PDO::FETCH_ASSOC);

if ($basketItem) {
    // Update quantity
    $update = $db->prepare('UPDATE basket SET quantity = quantity + 1 WHERE id = ?');
    $update->execute([$basketItem['id']]);
} else {
    // Insert new row
    $insert = $db->prepare('INSERT INTO basket (user_id, service_id, quantity) VALUES (?, ?, 1)');
    $insert->execute([$userId, $serviceId]);
}

echo json_encode(['success' => true]);
?>