<?php
require_once '../database/connectdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    //Verify input
    if (empty($username) || empty($name) || empty($email) || empty($password)) {
        die('All fields are required.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Invalid email format.');
    }

    try {
        $db = getDatabaseConnection();

        //Email or username already exists
        $stmt = $db->prepare('SELECT COUNT(*) FROM users WHERE email_ = ? OR username_ = ?');
        $stmt->execute([$email, $username]);
        if ($stmt->fetchColumn() > 0) {
            die('Email or username already exists.');
        }

        //Hashing the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        //Insert
        $stmt = $db->prepare('INSERT INTO users (username_, name_, email_, password_) VALUES (?, ?, ?, ?)');
        $stmt->execute([$username, $name, $email, $hashedPassword]);

        // Redirect to index.php
        header('Location: ../homepage/index.php');
        exit();
    } catch (PDOException $e) {
        die('Error: ' . $e->getMessage());
    }
}
?>