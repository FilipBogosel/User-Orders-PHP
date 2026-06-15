<?php
require_once '../config/authCheck.php'; // starts session + guards + CORS
require_once '../config/database.php';  // gives $MySQLConnection

$data = json_decode(file_get_contents('php://input'), true);

$category = $data['category'] ?? '';
function getAllCategoriesForLast3Sessions(): array
{
    $categories = [];
    if(!isset($_SESSION['last3Orders'])) return $categories;
    foreach ($_SESSION['last3Orders'] as $lastOrder) {
        foreach ($lastOrder['items'] as $item) {
            $categories[] = explode('-', $item['name'])[0];
        }
    }
    return $categories;
}

$categories = getAllCategoriesForLast3Sessions();
if(in_array($category, $categories)){
    echo json_encode(['hasRecentCategory' => true]);
} else {
    echo json_encode(['hasRecentCategory' => false]);
}
exit;
