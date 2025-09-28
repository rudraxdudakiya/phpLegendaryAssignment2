<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$product_id = intval($_POST['product_id'] ?? 0);
$category_id = intval($_POST['category_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$discount = floatval($_POST['discount'] ?? 0);
$active = isset($_POST['active']) ? 1 : 0;

if ($category_id <= 0 || $name === '' || $price <= 0) {
    echo json_encode(['success' => false, 'message' => 'Category, name, and price are required']);
    exit;
}

$imagePath = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
    $imageTmpPath = $_FILES['image']['tmp_name'];
    $imageName = basename($_FILES['image']['name']);
    $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Invalid image file type']);
        exit;
    }

    $uploadDir = 'uploads/products/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $destPath = $uploadDir . $imageName;

    if (move_uploaded_file($imageTmpPath, $destPath)) {
        $imagePath = $destPath;
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
        exit;
    }
}

if ($product_id > 0) {
    // Update existing product
    if ($imagePath !== null) {
        $sql = "UPDATE products SET category_id=$category_id, name='$name', description='$description', price=$price, discount=$discount, active=$active, image='$imagePath' WHERE product_id=$product_id";
    } else {
        $sql = "UPDATE products SET category_id=$category_id, name='$name', description='$description', price=$price, discount=$discount, active=$active WHERE product_id=$product_id";
    }
    $action = 'updated';
} else {
    // Add new product
    $imageInsertPath = $imagePath !== null ? $imagePath : '';
    $sql = "INSERT INTO products (category_id, name, description, price, discount, active, image) VALUES ($category_id, '$name', '$description', $price, $discount, $active, '$imageInsertPath')";
    $action = 'added';
}

if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true, 'message' => "Product $action successfully"]);
} else {
    echo json_encode(['success' => false, 'message' => "Failed to $action product: " . $conn->error]);
}

$conn->close();
?>
