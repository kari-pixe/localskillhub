<?php
require_once '../db.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$type = $data['type'] ?? '';
$phone = $data['phone'] ?? '';
$location = $data['location'] ?? '';
$skills = $data['skills'] ?? '';
if ($name && $email && $password && $type) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, type, phone, location, skills) VALUES (?, ?, ?, ?, ?, ?, ?)');
    try {
        $stmt->execute([$name, $email, $hash, $type, $phone, $location, $skills]);
        echo json_encode(['success' => true, 'message' => 'Registration successful.']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Email already exists or error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled.']);
} 