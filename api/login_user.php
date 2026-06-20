<?php
require_once '../db.php';
session_start();
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$type = $data['type'] ?? '';
if ($email && $password && $type) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND type = ?');
    $stmt->execute([$email, $type]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['type'] = $user['type'];
        echo json_encode(['success' => true, 'message' => 'Login successful.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
} 