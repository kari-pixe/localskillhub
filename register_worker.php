<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $location = $_POST['location'] ?? '';
    $skill = $_POST['skill'] ?? '';
    $verified = isset($_POST['verified']) ? 1 : 0;

    if ($name && $phone && $location && $skill) {
        $stmt = $pdo->prepare('INSERT INTO workers (name, phone, location, skill, verified) VALUES (?, ?, ?, ?, ?)');
        try {
            $stmt->execute([$name, $phone, $location, $skill, $verified]);
            echo json_encode(['success' => true, 'message' => 'Registration successful.']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?> 