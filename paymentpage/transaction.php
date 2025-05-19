<?php
session_start();
require_once '../database/connectdb.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

$userId = $_SESSION['id'];
$total_amount = isset($_POST['total_amount']) ? floatval($_POST['total_amount']) : 0;
$tax_amount = isset($_POST['tax_amount']) ? floatval($_POST['tax_amount']) : 0;
$final_amount = isset($_POST['final_amount']) ? floatval($_POST['final_amount']) : 0;

if ($total_amount <= 0 || $final_amount <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid amount']);
    exit();
}

try {
    $db = getDatabaseConnection();
    $stmt = $db->prepare('INSERT INTO transactions (user_id, total_amount, tax_amount, final_amount, payment_status) VALUES (?, ?, ?, ?, 1)');
    $stmt->execute([$userId, $total_amount, $tax_amount, $final_amount]);
    $transactionId = $db->lastInsertId();

    // Clear the user's basket
    $clearBasket = $db->prepare('DELETE FROM basket WHERE user_id = ?');
    $clearBasket->execute([$userId]);

    echo json_encode(['success' => true, 'transaction_id' => $transactionId]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>