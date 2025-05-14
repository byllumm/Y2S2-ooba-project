<?php
session_start();
require_once 'connectdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDatabaseConnection();

    // Validate required fields
    $userId = $_SESSION['id'];
    $categoryId = $_POST['category_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $deliveryTime = $_POST['delivery_time'];

    // Handle thumbnail upload
if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
    $thumbnailTmpPath = $_FILES['thumbnail']['tmp_name'];
    $thumbnailName = uniqid() . '-' . $_FILES['thumbnail']['name'];
    $thumbnailPath = '../images/' . $thumbnailName; // Updated path
    move_uploaded_file($thumbnailTmpPath, $thumbnailPath);
} else {
    die('Thumbnail upload failed.');
}

    // Insert the new service into the database
    $stmt = $db->prepare('
        INSERT INTO services (user_id, category_id, title_, description_, price_, delivery_time, media_url)
        VALUES (:user_id, :category_id, :title, :description, :price, :delivery_time, :media_url)
    ');
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
    $stmt->bindParam(':title', $title, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':price', $price, PDO::PARAM_STR);
    $stmt->bindParam(':delivery_time', $deliveryTime, PDO::PARAM_INT);
    $stmt->bindParam(':media_url', $thumbnailPath, PDO::PARAM_STR);
    $stmt->execute();

    // Get the ID of the newly inserted service
    $serviceId = $db->lastInsertId();

    // Handle additional media uploads
    if (isset($_FILES['media'])) {
    foreach ($_FILES['media']['tmp_name'] as $index => $tmpName) {
        if ($_FILES['media']['error'][$index] === UPLOAD_ERR_OK) {
            $mediaName = uniqid() . '-' . $_FILES['media']['name'][$index];
            $mediaPath = '../images/' . $mediaName; // Updated path
            move_uploaded_file($tmpName, $mediaPath);

            // Insert media into the service_media table
            $mediaStmt = $db->prepare('
                INSERT INTO service_media (service_id, media_url)
                VALUES (:service_id, :media_url)
            ');
            $mediaStmt->bindParam(':service_id', $serviceId, PDO::PARAM_INT);
            $mediaStmt->bindParam(':media_url', $mediaPath, PDO::PARAM_STR);
            $mediaStmt->execute();
        }
    }
}
    // Redirect back to the user page
    header('Location: ../userpage/userpage.php');
    exit();
} else {
    die('Invalid request method.');
}
?>