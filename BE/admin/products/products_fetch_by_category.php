<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
if ($category_id <= 0) {
    echo json_encode(['error' => 'Invalid category_id']);
    exit;
}

$sql = "SELECT p.product_id, p.name, p.price, p.discount, p.image, p.active, c.name AS category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.category_id 
        WHERE p.category_id = ?
        ORDER BY p.name";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $category_id);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);

$stmt->close();
$conn->close();
?>
