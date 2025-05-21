<?php
session_start();
require_once '../database/connectdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['email']); // Can be either email or username
    $password = trim($_POST['password']);

    try {
        $db = getDatabaseConnection();

        // Fetch user by email or username
        $stmt = $db->prepare('SELECT * FROM users WHERE email_ = ? OR username_ = ?');
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_'])) {
            // Set session variables
            $_SESSION['id'] = $user['id_'];
            $_SESSION['username'] = $user['username_'];
            $_SESSION['name'] = $user['name_'];
            $_SESSION['is_admin'] = $user['is_admin'];
             $_SESSION['profile_picture'] = $user['profile_picture'];

            echo json_encode(['success' => true, 'message' => 'Logged in successfully!']);
            exit();
        } 
        
        else {
            echo json_encode(['success' => false, 'message' => 'Invalid username/email or password.']);
            exit();
        }
    } 
    catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'An error occured. Please try again.']);
        exit();
    }
}
?>