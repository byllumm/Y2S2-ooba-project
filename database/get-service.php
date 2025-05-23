<?php
require_once 'connectdb.php';
$db = getDatabaseConnection();

$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare('SELECT * FROM services WHERE id_ = ?');
$stmt->execute([$id]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($service);