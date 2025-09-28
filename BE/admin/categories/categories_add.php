<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$name = trim($_POST['name'] ?? '');
if ($name == '') {
    echo json_encode(['success' => false, 'message' => 'Category name is required']);
    exit;
}

$sql_check = "SELECT category_id FROM categories WHERE name = '$name'";
$result = $conn->query($sql_check);
if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Category already exists']);
    exit;
}

$sql_insert = "INSERT INTO categories (name) VALUES ('$name')";
if ($conn->query($sql_insert) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Category added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add category']);
}

$conn->close();
?>
