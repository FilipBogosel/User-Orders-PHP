<?php
$DataSourceName = 'mysql:host=localhost;dbname=Orders';
$user = 'root';
$password = 'root'; 

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $MySQLConnection = new PDO($DataSourceName, $user, $password, $options);
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode(["error" => "Database connection failed", "message" => $e->getMessage()]));
}