<?php
require_once 'connectdb.php';

$db = getDatabaseConnection();
$stmt = $db->query("SELECT id_, password_ FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    $hashedPassword = password_hash($user['password_'], PASSWORD_DEFAULT);
    $updateStmt = $db->prepare("UPDATE users SET password_ = ? WHERE id_ = ?");
    $updateStmt->execute([$hashedPassword, $user['id_']]);
}
?>