<?php
header('Content-Type: application/json');
include '../../../db_conn.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['user_id'];

$sql="DELETE FROM users WHERE user_id=$id";
$response=[];

if($conn->query($sql)) {
    $response['status']="success";
    $response['message']="Deleted category with id:$id";
} else {
    $response['status']="failed";
    $response['message']="Not deleted";
}

echo json_encode($response);
