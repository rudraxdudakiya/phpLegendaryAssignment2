<?php
session_start();
header('Content-Type: application/json');
include '../../db_conn.php';

  $user_captcha = trim($_POST['captcha'] ?? '');

    if (empty($user_captcha) || strtolower($user_captcha) !== strtolower($_SESSION['captcha'])) {
        echo json_encode(['success' => false, 'message' => 'Captcha validation failed. Please try again.']);
        exit;
    }

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

$sql_check = "SELECT user_id FROM users WHERE email = '$email' OR username = '$username'";
$result_check = $conn->query($sql_check);
if ($result_check && $result_check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username or Email already exists']);
    exit;
}

$result = $conn->query("SELECT COUNT(*) as count FROM users");
$row = $result->fetch_assoc();
$role = ($row['count'] == 0) ? 'admin' : 'customer';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql_insert = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', '$role')";
if ($conn->query($sql_insert) === TRUE) {
    echo json_encode(['success' => true, 'message' => "Registered successfully as $role"]);
} else {
    echo json_encode(['success' => false, 'message' => 'Registration failed']);
}

$conn->close();
exit;
?>

 <!-- 60803289 SERVAY ID -->