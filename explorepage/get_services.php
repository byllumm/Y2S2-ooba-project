<?php
require_once '../database/connectdb.php';
$db = getDatabaseConnection();

function getServices($db, $searchQuery, $page = 1, $servicesPerPage = 12, $minPrice = null, $maxPrice = null, $category = null) {
    $offset = ($page - 1) * $servicesPerPage;
    $searchTerm = '%' . $searchQuery . '%';

    $whereClauses = [];
    $params = [];

    if ($searchQuery !== '') {
        $whereClauses[] = 'services.title_ LIKE :search';
        $params[':search'] = $searchTerm;
    }

    if ($minPrice !== null && is_numeric($minPrice)) {
        $whereClauses[] = 'services.price_ >= :min_price';
        $params[':min_price'] = $minPrice;
    }

    if ($maxPrice !== null && (is_numeric($maxPrice)) ) {
        $whereClauses[] = 'services.price_ <= :max_price';
        $params[':max_price'] = $maxPrice;
    }

    if($category !== null && $category !== '') {
        $whereClauses[] = 'categories.name_ = :category';
        $params[':category'] = $category;
    }

    $whereClause = count($whereClauses) > 0 ? ' WHERE ' . implode(' AND ', $whereClauses) : '';

    $countQuery = '
        SELECT COUNT(*) FROM services
            JOIN users ON services.user_id = users.id_
            JOIN categories ON services.category_id = categories.id_
        ' . $whereClause;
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

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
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
$minPrice = isset($_GET['min_price']) ? $_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) ? $_GET['max_price'] : null;
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($maxPrice === 'Infinity') {
    $maxPrice = null;
}

try {
    $result = getServices($db, $searchQuery, $page, 12, $minPrice, $maxPrice, $category);

    echo json_encode([
        'services' => $result['services'],
        'totalPages' => $result['totalPages'],
        'currentPage' => $page
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
