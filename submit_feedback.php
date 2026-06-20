<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db.php';
    $name = $_POST['name'] ?? '';
    $role = $_POST['role'] ?? '';
    $story = $_POST['story'] ?? '';
    if ($name && $role && $story) {
        $stmt = $pdo->prepare('INSERT INTO feedback (name, role, story) VALUES (?, ?, ?)');
        $stmt->execute([$name, $role, $story]);
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Thank You</title><link rel="stylesheet" href="style.css"></head><body><div class="form-container" style="text-align:center;"><h2>Thank you for your feedback!</h2><p>Your story has been published successfully.</p><a href="feedback.php" class="btn">Back to Feedback</a></div></body></html>';
        exit;
    }
}
header('Location: feedback.php');
exit; 