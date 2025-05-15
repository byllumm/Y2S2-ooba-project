<?php
session_start();
require_once '../database/connectdb.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$db = getDatabaseConnection();
$currentUserId = $_SESSION['id'];

$stmt = $db->prepare("
    SELECT 
        m.service_id,
        m.message_ AS last_message,
        m.send_at,
        u.id_ AS other_user_id,
        u.name_ AS other_user_name,
        u.profile_picture,
        s.title_ AS service_title
    FROM messages m
    INNER JOIN (
        SELECT service_id, 
            CASE 
                WHEN sender_id = :uid THEN receiver_id 
                ELSE sender_id
            END AS other_user_id,
            MAX(send_at) AS latest
        FROM messages
        WHERE sender_id = :uid OR receiver_id = :uid
        GROUP BY service_id, 
                CASE 
                    WHEN sender_id = :uid THEN receiver_id 
                    ELSE sender_id
                END
    ) latest_msg 
        ON m.service_id = latest_msg.service_id 
        AND m.send_at = latest_msg.latest
        AND (
            (m.sender_id = :uid AND m.receiver_id = latest_msg.other_user_id)
            OR (m.receiver_id = :uid AND m.sender_id = latest_msg.other_user_id)
        )
    INNER JOIN users u 
        ON u.id_ = latest_msg.other_user_id
    INNER JOIN services s 
        ON m.service_id = s.id_
    ORDER BY m.send_at DESC
");

$stmt->execute(['uid' => $currentUserId]);
$conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($conversations);