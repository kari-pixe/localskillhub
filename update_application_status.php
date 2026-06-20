<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'employer') {
    header('Location: login.html');
    exit;
}
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['application_id'], $_POST['status'])) {
    $application_id = $_POST['application_id'];
    $status = $_POST['status'];
    if (in_array($status, ['accepted', 'rejected'])) {
        $stmt = $pdo->prepare('UPDATE applications SET status = ? WHERE id = ?');
        $stmt->execute([$status, $application_id]);
    }
}
header('Location: dashboard.php');
exit; 