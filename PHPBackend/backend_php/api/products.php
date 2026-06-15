<?php
require_once '../config/authCheck.php'; // starts session + guards + CORS
require_once '../config/database.php';  // gives $MySQLConnection




global $MySQLConnection;
$stmt = $MySQLConnection->prepare('SELECT * FROM Product');
$stmt->execute();
$products = $stmt->fetchAll();



echo json_encode($products);
exit;