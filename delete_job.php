<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'employer') {
    header('Location: login.html');
    exit;
}
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id'])) {
    $job_id = intval($_POST['job_id']);
    $employer_id = $_SESSION['user_id'];
    // Ensure the job belongs to the logged-in employer
    $stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ? AND employer_id = ?');
    $stmt->execute([$job_id, $employer_id]);
    if ($stmt->rowCount() > 0) {
        // Delete the job
        $delete = $pdo->prepare('DELETE FROM jobs WHERE id = ?');
        $delete->execute([$job_id]);
    }
}
header('Location: profile.php');
exit;
?>

<footer>
    <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
</footer> 