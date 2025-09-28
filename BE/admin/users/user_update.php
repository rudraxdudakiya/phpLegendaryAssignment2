<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['user_id'], $data['username'], $data['email'], $data['role'], $data['blocked'])) {
    echo json_encode(['status' => 'failed', 'message' => 'Missing required fields']);
    exit;
}

$userId = (int)$data['user_id'];
$username = $data['username'];
$email = $data['email'];
$role = $data['role'];
$blocked = (int)$data['blocked'];

$sql = "UPDATE users SET username = ?, email = ?, role = ?, blocked = ? WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssii", $username, $email, $role, $blocked, $userId);

$response = [];

if ($stmt->execute()) {
    $response['status'] = "success";
    $response['message'] = "User updated successfully!";
} else {
    $response['status'] = "failed";
    $response['message'] = "Error updating user: " . $stmt->error;
}

echo json_encode($response);

$stmt->close();
$conn->close();
?>
