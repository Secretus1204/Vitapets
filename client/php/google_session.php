<?php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!empty($data['email'])) {
    $_SESSION['user_id'] = $data['email']; // or a real user ID if you have one
    $_SESSION['email'] = $data['email'];
    $_SESSION['name'] = $data['name'] ?? '';
    $_SESSION['photo'] = $data['photo'] ?? '';
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>