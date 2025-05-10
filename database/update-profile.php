<?php
session_start();
require_once '../database/connectdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id'])) {
    $db = getDatabaseConnection();
    $id = $_SESSION['id'];

    // Use session values as fallback if fields are empty
    $username = trim($_POST['username']);
    if ($username === '') $username = $_SESSION['username'];

    $name = trim($_POST['name']);
    if ($name === '') $name = $_SESSION['name'];

    $description = trim($_POST['description']);
    if ($description === '' && isset($_SESSION['description'])) $description = $_SESSION['description'];

    $password = trim($_POST['password']);

    // Handle profile picture upload or fallback to session
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $targetDir = '../images/users';
        $filename = 'profile_' . $id . '_' . time() . '.' . $ext;
        $targetFile = $targetDir . $filename;
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetFile);
        $profile_picture = $targetFile;
    } elseif (isset($_SESSION['profile_picture'])) {
        $profile_picture = $_SESSION['profile_picture'];
    }


    $sql = "UPDATE users SET username_ = ?, name_ = ?, description_ = ?, profile_picture = ?" . (!empty($password) ? ", password_ = ?" : "") . " WHERE id_ = ?";
    $params = [$username, $name, $description, $profile_picture];
    if (!empty($password)) {
        $params[] = password_hash($password, PASSWORD_DEFAULT);
    }
    $params[] = $id;

    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    // Update session variables
    $_SESSION['username'] = $username;
    $_SESSION['name'] = $name;
    $_SESSION['description'] = $description;
    $_SESSION['profile_picture'] = $profile_picture;

    header('Location: ../userpage/userpage.php?success=Profile updated');
    exit();
}
header('Location: ../userpage/userpage.php?error=Unauthorized');
exit();
