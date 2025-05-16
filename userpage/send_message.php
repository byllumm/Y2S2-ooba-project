<?php
session_start();
require_once '../database/connectdb.php';

header('Content-Type: application/json');

if(!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$currentUserId = $_SESSION['id'];

$input = json_decode(file_get_contents('php://input'), true);
if(!isset($input['service_id'], $input['other_user_id'], $input['message'])) {
    echo json_encode(['error' => 'Missing message parameters']);
    exit;
}

$serviceId = intval($input['service_id']);
$otherUserId = intval($input['other_user_id']);
$message = htmlspecialchars($input['message']);

$db = getDatabaseConnection();

$stmt = $db->prepare("
    INSERT INTO messages (service_id, sender_id, receiver_id, message_)
    VALUES (:service_id, :sender_id, :receiver_id, :message)
");

try {
    $stmt->execute([
        'service_id' => $serviceId,
        'sender_id' => $currentUserId,
        'receiver_id' => $otherUserId,
        'message' => $message
    ]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>