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
    WHERE 
        (
            u.id_ = :current_user_id OR 
            :current_user_id IN (m.sender_id, m.receiver_id)
        )
        AND 
        (
            m.sender_id = u.id_ OR 
            m.receiver_id = u.id_ OR
            m.sender_id = :current_user_id OR 
            m.receiver_id = :current_user_id
        )
    GROUP BY 
        s.id_,
        s.title_,
        u.id_,
        u.name_,
        u.profile_picture,
        m.message_
    ORDER BY 
        last_timestamp DESC;

";

$stmt = $db->prepare($query);
$stmt->execute();
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($notifications);