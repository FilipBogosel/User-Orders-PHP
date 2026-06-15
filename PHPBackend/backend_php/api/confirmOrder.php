<?php

require_once '../config/authCheck.php'; // starts session + guards + CORS
require_once '../config/database.php';  // gives $MySQLConnection

$data = json_decode(file_get_contents('php://input'), true);

$items = $data['items'] ?? [];
$totalPrice = $data['totalPrice'] ?? 0.0;
$currentUserId = $_SESSION['user_id'];

// ── your logic here ──────────────────────────────────────────

global $MySQLConnection;

try {
    $stmtCreateOrder = $MySQLConnection->prepare('INSERT INTO Orders (userID, totalPrice) VALUES (?, ?)');
    $stmtCreateOrder->execute([$currentUserId, $totalPrice]);
    $orderID = $MySQLConnection->lastInsertId();

    $stmtAddOrderItem = $MySQLConnection->prepare('INSERT INTO OrderItem (orderID, productID) VALUES (?, ?)');
    foreach ($items as $item) {
        $stmtAddOrderItem->execute([$orderID, $item['id']]);
    }

    function trackLastOrder($orderID, $items){
        $_SESSION['last3Orders'] = $_SESSION['last3Orders'] ?? [];
        if(count($_SESSION['last3Orders']) >= 3){
            array_shift($_SESSION['last3Orders']);
        }
        $_SESSION['last3Orders'][] = ['orderID' => $orderID, 'items' => $items];
    }

    trackLastOrder($orderID, $items);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

// ─────────────────────────────────────────────────────────────

echo json_encode(['success' => true, 'orderID' => $orderID]);
exit;