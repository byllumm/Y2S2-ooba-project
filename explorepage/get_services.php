<?php
require_once '../database/connectdb.php';
$db = getDatabaseConnection();

function getServices($db, $searchQuery, $page = 1, $servicesPerPage = 12) {
    $offset = ($page - 1) * $servicesPerPage;
    $searchTerm = '%' . $searchQuery . '%';

    $whereClause = '';
    $params = [];

    if ($searchQuery !== '') {
        $whereClause = ' WHERE services.title_ LIKE :search ';
        $params[':search'] = $searchTerm;
    }

    $countQuery = 'SELECT COUNT(*) FROM services' . $whereClause;
    $countStmt = $db->prepare($countQuery);
    $countStmt->execute($params);
    $totalServices = $countStmt->fetchColumn();
    $totalPages = ceil($totalServices / $servicesPerPage);

    $sql = '
        SELECT services.title_, services.price_, services.media_url, services.avg_rating,
               users.name_, categories.name_ AS category_name, services.id_ as service_id
        FROM services
        JOIN users ON services.user_id = users.id_
        JOIN categories ON services.category_id = categories.id_
        ' . $whereClause . '
        LIMIT :limit OFFSET :offset
    ';

    $stmt = $db->prepare($sql);

    if ($searchQuery !== '') {
        $stmt->bindValue(':search', $searchTerm, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $servicesPerPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
    'services' => $stmt->fetchAll(PDO::FETCH_ASSOC),
    'totalPages' => $totalPages,
    'currentPage' => $page
];
}

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    $result = getServices($db, $searchQuery, $page);

    echo json_encode([
        'services' => $result['services'],
        'totalPages' => $result['totalPages'],
        'currentPage' => $page
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
