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

$stmt = $db->prepare('SELECT id, quantity FROM basket WHERE user_id = ? AND service_id = ?');
$stmt->execute([$userId, $serviceId]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    echo json_encode(['success' => false, 'error' => 'Item not found']);
    exit();
}

if ($item['quantity'] > 1) {
    $update = $db->prepare('UPDATE basket SET quantity = quantity - 1 WHERE id = ?');
    $update->execute([$item['id']]);
    $newQuantity = $item['quantity'] - 1;
} else {
    $delete = $db->prepare('DELETE FROM basket WHERE id = ?');
    $delete->execute([$item['id']]);
    $newQuantity = 0;
}

echo json_encode(['success' => true, 'newQuantity' => $newQuantity]);
?>