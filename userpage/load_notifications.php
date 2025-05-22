<?php
session_start();
require_once '../database/connectdb.php';
$db = getDatabaseConnection();

header('Content-Type: application/json');

$query = "
    SELECT
        m1.service_id,
        s.title_ AS service_title,
        CASE
            WHEN m1.sender_id = :current_user_id THEN m1.receiver_id
            ELSE m1.sender_id
        END AS other_user_id,
        u.name_ AS other_user_name,
        u.profile_picture,
        m1.message_ AS last_message,
        m1.send_at AS last_timestamp
    FROM messages m1
    JOIN (
        SELECT
            service_id,
            CASE
                WHEN sender_id = :current_user_id THEN receiver_id
                ELSE sender_id
            END AS other_user_id,
            MAX(send_at) AS max_send_at
        FROM messages
        WHERE sender_id = :current_user_id OR receiver_id = :current_user_id
        GROUP BY service_id, other_user_id
    ) m2 ON m1.service_id = m2.service_id
        AND (
            (m1.sender_id = :current_user_id AND m1.receiver_id = m2.other_user_id)
            OR
            (m1.receiver_id = :current_user_id AND m1.sender_id = m2.other_user_id)
        )
        AND m1.send_at = m2.max_send_at
    JOIN services s ON s.id_ = m1.service_id
    JOIN users u ON u.id_ = m2.other_user_id
    ORDER BY m1.send_at DESC
";
$stmt = $db->prepare($query);
$stmt->execute(['current_user_id' => $_SESSION['id']]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($notifications);
exit;