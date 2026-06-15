<?php
header('Access-Control-Allow-Origin: http://localhost:5500');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_start();
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

$username = trim($data['username'] ?? '');

if (!$username) {
    http_response_code(400);
    echo json_encode(['error' => 'Username and password required.']);
    exit;
}

global $MySQLConnection;

$statement = $MySQLConnection->prepare('SELECT * FROM User WHERE username = ?');
$statement->execute([$username]);
$user = $statement->fetch();

if(!$user){
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];

echo json_encode(['success' => true, 'username' => $user['username']]);



