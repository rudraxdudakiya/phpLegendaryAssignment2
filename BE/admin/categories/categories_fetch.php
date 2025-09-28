<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$sql = "SELECT category_id, name FROM categories ORDER BY name ASC";
$result = $conn->query($sql);

$categories = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

echo json_encode($categories);
$conn->close();
?>
