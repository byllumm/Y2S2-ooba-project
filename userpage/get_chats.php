<?php
session_start();
require_once '../database/connectdb.php';

header('Content-Type: application/json');

if(!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$db = getDatabaseConnection();
$currentUserId = $_SESSION['id'];