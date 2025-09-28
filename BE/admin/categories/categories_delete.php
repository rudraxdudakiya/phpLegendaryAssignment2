<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
    exit;
}

$sql_delete = "DELETE FROM categories WHERE category_id = $id";
if ($conn->query($sql_delete) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Category deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete category']);
}

$conn->close();
?>
