<?php
session_start();
require_once '../database/connectdb.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

if (!isset($_GET['service_id'], $_GET['other_user_id'])) {
    echo json_encode(['error' => 'Missing required parameters.']);
    exit;
}

$serviceId = intval($_GET['service_id']);
$otherUserId = intval($_GET['other_user_id']);
$currentUserId = $_SESSION['id'];

if ($serviceId <= 0 || $otherUserId <= 0) {
    echo json_encode(['error' => 'Invalid parameters.']);
    exit;
}

$db = getDatabaseConnection();

$stmt = $db->prepare("
    SELECT m.sender_id, m.receiver_id, m.message_, m.send_at
    FROM messages m
    WHERE m.service_id = :service_id
      AND (
          (m.sender_id = :current_user AND m.receiver_id = :other_user)
          OR (m.receiver_id = :current_user AND m.sender_id = :other_user)
      )
    ORDER BY m.send_at ASC
");

$stmt->execute([
    'service_id' => $serviceId,
    'current_user' => $currentUserId,
    'other_user' => $otherUserId
]);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($messages);