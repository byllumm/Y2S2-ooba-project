<?php
session_start();
require_once 'connectdb.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$userId = $_SESSION['id'];
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
$serviceId = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;

if ($serviceId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid service ID']);
    exit();
}

$db = getDatabaseConnection();

$stmt = $db->prepare('SELECT user_id FROM services WHERE id_ = ?');
$stmt->execute([$serviceId]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'Service not found']);
    exit();
}

if (!$isAdmin && $service['user_id'] != $userId) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Permission denied']);
    exit();
}

$stmt = $db->prepare('SELECT COUNT(*) FROM service_requests WHERE service_id = ? AND status_ != 2');
$stmt->execute([$serviceId]);
$pendingRequests = $stmt->fetchColumn();

if ($pendingRequests > 0) {
    http_response_code(409);
    echo json_encode(['success' => false, 'error' => 'Cannot delete service with active or pending requests']);
    exit();
}

$stmt = $db->prepare('DELETE FROM services WHERE id_ = ?');
$stmt->execute([$serviceId]);

echo json_encode(['success' => true]);
?>