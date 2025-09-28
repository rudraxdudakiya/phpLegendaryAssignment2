<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

$result = $conn->query("SELECT image FROM products WHERE product_id = $id");
if ($result && $row = $result->fetch_assoc()) {
    $imagePath = $row['image'];
    if ($imagePath && file_exists($imagePath)) {
        unlink($imagePath); 
    }
}

$sql = "DELETE FROM products WHERE product_id = $id";
if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete product']);
}

$conn->close();
?>
