<?php
header('Access-Control-Allow-Origin: http://localhost:5500');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_start();

if(!isset($_SESSION['user_id'])){
    http_response_code(401);
    echo json_encode(['error' => 'No active session!']);
    exit;
}

echo json_encode(['logged_in' => true, 'username' => $_SESSION['username']]);