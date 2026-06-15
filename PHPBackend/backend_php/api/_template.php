<?php
require_once '../config/authCheck.php'; // starts session + guards + CORS
require_once '../config/database.php';  // gives $MySQLConnection

// Read JSON body (for POST)
$data = json_decode(file_get_contents('php://input'), true);

// Read query params (for GET)
$id = (int)($_GET['id'] ?? 0);

// ── your logic here ──────────────────────────────────────────

$stmt = $MySQLConnection->prepare('SELECT * FROM items WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();

// ─────────────────────────────────────────────────────────────

echo json_encode($row);
exit;