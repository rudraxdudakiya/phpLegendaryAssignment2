<?php
header('Content-Type: application/json');
include '../../db_conn.php';

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($user_id <= 0 || $product_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// Get or create cart for user
$sqlCart = "SELECT cart_id FROM carts WHERE user_id = ?";
$stmtCart = $conn->prepare($sqlCart);
$stmtCart->bind_param("i", $user_id);
$stmtCart->execute();
$stmtCart->bind_result($cart_id);

if (!$stmtCart->fetch()) {
    $stmtCart->close();
    $insertCart = "INSERT INTO carts (user_id) VALUES (?)";
    $stmtInsert = $conn->prepare($insertCart);
    $stmtInsert->bind_param("i", $user_id);
    if (!$stmtInsert->execute()) {
        echo json_encode(['success' => false, 'message' => 'Failed to create cart']);
        exit;
    }
    $cart_id = $stmtInsert->insert_id;
    $stmtInsert->close();
} else {
    $stmtCart->close();
}

// Check if product already in cart
$sqlCheck = "SELECT cart_item_id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("ii", $cart_id, $product_id);
$stmtCheck->execute();
$stmtCheck->bind_result($cart_item_id, $existing_qty);
if ($stmtCheck->fetch()) {
    $stmtCheck->close();
    // Update quantity
    $new_qty = $existing_qty + $quantity;
    $sqlUpdate = "UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param("ii", $new_qty, $cart_item_id);
    if ($stmtUpdate->execute()) {
        echo json_encode(['success' => true, 'message' => 'Quantity updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
    }
    $stmtUpdate->close();
} else {
    $stmtCheck->close();
    // Insert new cart item
    $sqlInsert = "INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)";
    $stmtInsert = $conn->prepare($sqlInsert);
    $stmtInsert->bind_param("iii", $cart_id, $product_id, $quantity);
    if ($stmtInsert->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product added to cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add product']);
    }
    $stmtInsert->close();
}

$conn->close();
?>
