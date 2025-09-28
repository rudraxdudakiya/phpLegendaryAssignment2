<?php
session_start();
session_unset();  // clear session variables
session_destroy(); // destroy session
header('Content-Type: application/json');
echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
