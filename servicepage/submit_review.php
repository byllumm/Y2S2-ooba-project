<?php
session_start();
require_once '../database/connectdb.php';

$db = getDatabaseConnection();

$currentUserId = $_SESSION['id'];
$serviceId = intval($_POST['service_id']);
$rating = intval($_POST['review_rating']);
$comment = trim($_POST['review_text']);

$insert = $db->prepare('
    INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at)
    VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)
');
//Pode dar asneira (é mais um vai mas ya) pq se eu comprar o mesmo serviço 2 vezes simplesmente mete um qualquer
//deveriamos obrigar o usar e especificar qual o pedido deste serviço que ele quer caso tenha comprado mais q 1 vez 
//E deveriamos usar o State para saber se ja foi finalizado ou n
$stmt = $db->prepare('SELECT id_ FROM service_requests WHERE user_id = ? AND service_id = ?LIMIT 1');
$stmt->execute([$currentUserId, $serviceId]);
$serviceRequest = $stmt->fetch(PDO::FETCH_ASSOC);

if ($serviceRequest) {
    $insert->execute([
        $serviceRequest['id_'],
        $currentUserId,
        $rating,
        $comment
    ]);
}

header('Location: servicepage.php?id=' . $serviceId);
exit;