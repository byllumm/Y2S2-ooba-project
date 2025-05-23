<?php
session_start();
require_once 'connectdb.php';
$db = getDatabaseConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = intval($_POST['service_id']);
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $deliveryTime = $_POST['delivery_time'];

    // 1. Handle thumbnail (profile picture)
    $updateThumbnail = '';
    $params = [$title, $description, $price, $deliveryTime];
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $thumbnailTmpPath = $_FILES['thumbnail']['tmp_name'];
        $thumbnailName = uniqid() . '-' . $_FILES['thumbnail']['name'];
        $thumbnailPath = '../images/' . $thumbnailName;
        move_uploaded_file($thumbnailTmpPath, $thumbnailPath);

        $updateThumbnail = ', media_url=?';
        $params[] = $thumbnailPath;
    }

    $params[] = $serviceId;
    $params[] = $_SESSION['id'];

    // Update service info (and thumbnail if needed)
    $stmt = $db->prepare(
        'UPDATE services SET title_=?, description_=?, price_=?, delivery_time=?' . $updateThumbnail . ' WHERE id_=? AND user_id=?'
    );
    $stmt->execute($params);

    // 2. Handle service media
    if (isset($_FILES['media']) && count($_FILES['media']['name']) > 0 && $_FILES['media']['name'][0] !== '') {
        // Delete previous media for this service
        $deleteStmt = $db->prepare('DELETE FROM service_media WHERE service_id = ?');
        $deleteStmt->execute([$serviceId]);

        // Upload new media files
        foreach ($_FILES['media']['tmp_name'] as $index => $tmpName) {
            if ($_FILES['media']['error'][$index] === UPLOAD_ERR_OK) {
                $mediaName = uniqid() . '-' . $_FILES['media']['name'][$index];
                $mediaPath = '../images/' . $mediaName;
                move_uploaded_file($tmpName, $mediaPath);

                // Insert new media entry
                $mediaStmt = $db->prepare('INSERT INTO service_media (service_id, media_url) VALUES (?, ?)');
                $mediaStmt->execute([$serviceId, $mediaPath]);
            }
        }
    }

    header('Location: ../userpage/userpage.php');
    exit();
}
?>