<?php
session_start();
header('Content-Type: application/json');
include '../../db_conn.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$sql = "SELECT user_id, username, password, role, blocked FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result && $result->num_rows == 1) {
    $user = $result->fetch_assoc();
    
    if ($user['blocked']) {
        echo json_encode(['success' => false, 'message' => 'User is blocked']);
        exit;
    }

    if (password_verify($password, $user['password'])) {
    
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        echo json_encode(['success' => true, 'message' => 'Login successful', 'role' => $user['role'], 'user_id' => $user['user_id'] ]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid email or password']);

$conn->close();
?>
