<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$sql = "SELECT p.product_id, p.name, p.price, p.discount, p.image, p.active, c.name AS category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.category_id 
        ORDER BY p.name";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

echo json_encode($products);
$conn->close();
?>
