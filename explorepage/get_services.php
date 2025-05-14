<?php
require_once '../database/connectdb.php';
$db = getDatabaseConnection();

header('Content-Type: application/json');

$servicesPerPage = 12;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $servicesPerPage;

$totalStmt = $db->query('SELECT COUNT(*) FROM services');
$totalServices = $totalStmt->fetchColumn();
$totalPages = ceil($totalServices / $servicesPerPage);

$stmt = $db->prepare('
    SELECT services.title_, services.price_, services.media_url, services.avg_rating, users.name_, categories.name_ AS category_name, services.id_ as service_id
    FROM services 
    JOIN users ON services.user_id = users.id_
    JOIN categories ON services.category_id = categories.id_
    LIMIT :limit OFFSET :offset
');

$stmt->bindValue(':limit', $servicesPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'services' => $services,
    'totalPages' => $totalPages,
    'currentPage' => $page
]);