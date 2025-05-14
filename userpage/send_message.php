<?php
session_start();
require_once '../database/connectdb.php';

header('Content-Type: application/json');

if(!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$currentUserId = $_SESSION['id'];

$data = json_decode(file_get_contents('php://input'), true);
if(!isset($data['service_id'], $data['other_user_id'], $data['message'])) {
    json_encode(['error' => 'Missing message parameters']);
    exit;
}

$serviceId = intval($data['service_id']);
$otherUserId = intval($data['other_user_id']);
$message = htmlspecialchars($data['message']);

$db = getDatabaseConnection();

$stmt = $db->prepare("
    INSERT INTO messages (service_id, sender_id, receiver_id, message_)
    VALUES (:service_id, :sender_id, :receiver_id, :message)
");

$stmt->execute([
    'service_id' => $serviceId,
    'sender_id' => $currentUserId,
    'receiver_id' => $otherUserId,
    'message' => $message
]);

echo json_encode(['success' => true]);
?>