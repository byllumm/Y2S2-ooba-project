<?php
session_start();
require_once '../database/connectdb.php';

if (!isset($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

if (!isset($_POST['request_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing request_id']);
    exit();
}

$requestId = intval($_POST['request_id']);
$db = getDatabaseConnection();

// Only allow the freelancer to update their own service requests
$stmt = $db->prepare('
    UPDATE service_requests
    SET status_ = 2
    WHERE id_ = ? AND service_id IN (SELECT id_ FROM services WHERE user_id = ?)
');
$stmt->execute([$requestId, $_SESSION['id']]);

echo json_encode(['success' => true]);