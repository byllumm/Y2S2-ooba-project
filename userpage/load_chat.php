<?php
session_start();
require_once '../database/connectdb.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$currentUserId = $_SESSION['id'];

if (!isset($_GET['service_id'], $_GET['freelancer_id'], $_GET['current_user_id'])) {
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$serviceId = intval($_GET['service_id']);
$freelancerId = intval($_GET['freelancer_id']);
$currentUserIdFromGet = intval($_GET['current_user_id']);

if ($currentUserId !== $currentUserIdFromGet) {
    echo json_encode(['error' => 'Invalid user']);
    exit;
}

$db = getDatabaseConnection();

$stmt = $db->prepare("SELECT name_, profile_picture FROM users WHERE id_ = :freelancer_id LIMIT 1");
$stmt->execute(['freelancer_id' => $freelancerId]);
$freelancer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$freelancer) {
    echo json_encode(['error' => 'Freelancer not found']);
    exit;
}

$stmt = $db->prepare("SELECT title_ FROM services WHERE id_ = :service_id LIMIT 1");
$stmt->execute(['service_id' => $serviceId]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    echo json_encode(['error' => 'Service not found']);
    exit;
}

$stmt = $db->prepare("
    SELECT m.*, u.name_ AS receiver_name
    FROM messages m
    JOIN users u ON m.receiver_id = u.id_
    WHERE m.service_id = :service_id
      AND (
        (m.sender_id = :currentUserId AND m.receiver_id = :freelancerId)
        OR (m.sender_id = :freelancerId AND m.receiver_id = :currentUserId)
      )
    ORDER BY m.send_at ASC
");

$stmt->execute([
    'service_id' => $serviceId,
    'currentUserId' => $currentUserId,
    'freelancerId' => $freelancerId,
]);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'freelancer' => [
        'name' => $freelancer['name_'],
        'profile_picture' => $freelancer['profile_picture'] ?: '../images/default-user-image.png'
    ],
    'service' => [
        'title' => $service['title_']
    ],
    'messages' => $messages
]);

