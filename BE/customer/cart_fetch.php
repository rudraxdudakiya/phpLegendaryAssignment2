<?php
header('Content-Type: application/json');
include '../../db_conn.php';

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
if ($user_id <= 0) {
    echo json_encode([]);
    exit;
}

// Get user's cart id
$sqlCart = "SELECT cart_id FROM carts WHERE user_id = ?";
$stmtCart = $conn->prepare($sqlCart);
$stmtCart->bind_param("i", $user_id);
$stmtCart->execute();
$stmtCart->bind_result($cart_id);
if (!$stmtCart->fetch()) {
    echo json_encode([]); // no cart means empty
    $stmtCart->close();
    $conn->close();
    exit;
}
$stmtCart->close();

// Fetch cart items with product details
$sqlItems = "SELECT ci.cart_item_id AS cart_id, p.product_id, p.name AS product_name, p.price, p.image, ci.quantity
FROM cart_items ci
JOIN products p ON ci.product_id = p.product_id
WHERE ci.cart_id = ?
";
$stmtItems = $conn->prepare($sqlItems);
$stmtItems->bind_param("i", $cart_id);
$stmtItems->execute();
$result = $stmtItems->get_result();

$cart_items = [];
while($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
}

echo json_encode($cart_items);

$stmtItems->close();
$conn->close();
?>
