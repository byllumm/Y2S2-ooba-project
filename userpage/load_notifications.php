<?php
session_start();
require_once '../database/connectdb.php';
$db = getDatabaseConnection();

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$query = "
    SELECT 
        s.id_ AS service_id,
        s.title_ AS service_title,
        u.id_ AS freelancer_id,
        u.name_ AS freelancer_name,
        u.profile_picture,
        m.message_ AS last_message,
        MAX(m.send_at) AS last_timestamp
    FROM messages m
    JOIN services s ON s.id_ = m.service_id
    JOIN users u ON u.id_ = s.user_id
    GROUP BY service_id
    ORDER BY m.send_at DESC;
";

$stmt = $db->prepare($query);
$stmt->execute();
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($notifications);