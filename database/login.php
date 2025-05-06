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

            // Redirect to homepage
            header('Location: ../homepage/index.php?success=Logged in successfully!');
            exit();
        } else {
            header('Location: ../homepage/index.php?error=Invalid username/email or password.');
            exit();
        }
    } catch (PDOException $e) {
        header('Location: ../homepage/index.php?error=An error occurred. Please try again.');
        exit();
    }
}
?>