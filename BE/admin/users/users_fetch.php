<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$blocked_filter = isset($_GET['blocked']) ? $_GET['blocked'] : null;

if ($blocked_filter === '0' || $blocked_filter === '1') {
    $sql = "SELECT user_id, username, email, role, blocked, created_at FROM users WHERE blocked = $blocked_filter ORDER BY created_at DESC";
} else {
    $sql = "SELECT user_id, username, email, role, blocked, created_at FROM users ORDER BY created_at DESC";
}

$result = $conn->query($sql);

$users = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

echo json_encode($users);
$conn->close();
?>
