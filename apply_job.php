<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'worker') {
    header('Location: login.html');
    exit;
}
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id'])) {
    $job_id = $_POST['job_id'];
    $worker_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare('SELECT * FROM applications WHERE job_id = ? AND worker_id = ?');
    $stmt->execute([$job_id, $worker_id]);
    if ($stmt->rowCount() === 0) {
        $stmt = $pdo->prepare('INSERT INTO applications (job_id, worker_id) VALUES (?, ?)');
        $stmt->execute([$job_id, $worker_id]);
        $message = 'Applied successfully!';
    } else {
        $message = 'You have already applied to this job.';
    }
} else {
    $message = 'Invalid request.';
}
header('Location: jobs.php?msg=' . urlencode($message));
exit;
?>

<footer>
    <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
</footer> 