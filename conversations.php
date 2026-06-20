<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
require_once 'db.php';
$user_id = $_SESSION['user_id'];
// Fetch all users the current user has had a conversation with
$stmt = $pdo->prepare('SELECT u.id, u.name, u.type FROM users u WHERE u.id IN (
    SELECT DISTINCT CASE WHEN sender_id=? THEN receiver_id ELSE sender_id END FROM messages WHERE sender_id=? OR receiver_id=?
) AND u.id != ?');
$stmt->execute([$user_id, $user_id, $user_id, $user_id]);
$conversations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversations - Local Skill Hub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .convo-list { max-width: 700px; margin: 2rem auto; background: #fff; border-radius: 1.2rem; box-shadow: 0 2px 8px #2563eb22; padding: 2rem; }
        .convo-item { display: flex; align-items: center; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid #eee; }
        .convo-item:last-child { border-bottom: none; }
        .convo-name { font-weight: 600; color: #2563eb; }
        .convo-type { font-size: 0.95em; color: #888; margin-left: 0.7rem; }
        .convo-actions a { margin-left: 1rem; }
    </style>
</head>
<body style="background:#f4f7fb;">
    <header style="background:linear-gradient(90deg,#2563eb 60%,#14b8a6 100%);color:#fff;padding:2rem 0 1.2rem 0;text-align:center;border-bottom-left-radius:1.5rem;border-bottom-right-radius:1.5rem;">
        <h1><i class="fa-solid fa-comments"></i> Conversations</h1>
        <nav style="margin-top:1rem;">
            <a href="dashboard.php" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;">Dashboard</a>
            <a href="profile.php" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;">Profile</a>
            <a href="logout.php" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;">Logout</a>
        </nav>
    </header>
    <main class="convo-list">
        <h2 style="color:#2563eb;">Your Conversations</h2>
        <?php if ($conversations): ?>
            <?php foreach ($conversations as $c): ?>
                <div class="convo-item">
                    <span>
                        <span class="convo-name"><?= htmlspecialchars($c['name']) ?></span>
                        <span class="convo-type">(<?= htmlspecialchars(ucfirst($c['type'])) ?>)</span>
                    </span>
                    <span class="convo-actions">
                        <a href="profile.php?id=<?= $c['id'] ?>" class="btn btn-outline-primary btn-sm">View Profile</a>
                        <a href="messages.php?user_id=<?= $c['id'] ?>" class="btn btn-primary btn-sm">View Messages</a>
                    </span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You have no conversations yet.</p>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 