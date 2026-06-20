<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
require_once 'db.php';
$user_id = $_SESSION['user_id'];
$target_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$message = '';
// Handle sending a message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['to_id'], $_POST['message'])) {
    $to_id = intval($_POST['to_id']);
    $msg = trim($_POST['message']);
    if ($to_id && $msg) {
        $stmt = $pdo->prepare('INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)');
        $stmt->execute([$user_id, $to_id, $msg]);
        $target_id = $to_id;
    }
}
// Mark messages as read
if ($target_id) {
    $pdo->prepare('UPDATE messages SET is_read=1 WHERE receiver_id=? AND sender_id=?')->execute([$user_id, $target_id]);
}
// Fetch conversation list
$convo_stmt = $pdo->prepare('SELECT u.id, u.name FROM users u WHERE u.id IN (
    SELECT DISTINCT CASE WHEN sender_id=? THEN receiver_id ELSE sender_id END FROM messages WHERE sender_id=? OR receiver_id=?
) AND u.id != ?');
$convo_stmt->execute([$user_id, $user_id, $user_id, $user_id]);
$conversations = $convo_stmt->fetchAll();
// Fetch messages with selected user
$chat = [];
if ($target_id) {
    $chat_stmt = $pdo->prepare('SELECT m.*, u.name FROM messages m JOIN users u ON m.sender_id=u.id WHERE (m.sender_id=? AND m.receiver_id=?) OR (m.sender_id=? AND m.receiver_id=?) ORDER BY m.sent_at ASC');
    $chat_stmt->execute([$user_id, $target_id, $target_id, $user_id]);
    $chat = $chat_stmt->fetchAll();
    // Fetch target user name
    $target_stmt = $pdo->prepare('SELECT name FROM users WHERE id=?');
    $target_stmt->execute([$target_id]);
    $target_name = $target_stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Local Skill Hub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .chat-box { max-width: 700px; margin: 2rem auto; background: #fff; border-radius: 1.2rem; box-shadow: 0 2px 8px #2563eb22; padding: 2rem; }
        .chat-history { max-height: 350px; overflow-y: auto; margin-bottom: 1.5rem; }
        .msg { margin-bottom: 1.2rem; }
        .msg.me { text-align: right; }
        .msg .bubble { display: inline-block; padding: 0.7rem 1.2rem; border-radius: 1.2rem; background: #e3eaff; color: #222; }
        .msg.me .bubble { background: #2563eb; color: #fff; }
        .convo-list { margin-bottom: 2rem; }
        .convo-list a { display: block; padding: 0.7rem 1rem; border-radius: 0.7rem; color: #2563eb; text-decoration: none; margin-bottom: 0.5rem; background: #f4f7fb; }
        .convo-list a.active, .convo-list a:hover { background: #2563eb; color: #fff; }
    </style>
</head>
<body style="background:#f4f7fb;">
    <header style="background:linear-gradient(90deg,#2563eb 60%,#14b8a6 100%);color:#fff;padding:2rem 0 1.2rem 0;text-align:center;border-bottom-left-radius:1.5rem;border-bottom-right-radius:1.5rem;">
        <h1><i class="fa-solid fa-comments"></i> Messages</h1>
        <nav style="margin-top:1rem;">
            <a href="dashboard.php" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;">Dashboard</a>
            <a href="profile.php" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;">Profile</a>
            <a href="logout.php" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;">Logout</a>
        </nav>
    </header>
    <main class="chat-box">
        <div class="convo-list">
            <strong>Conversations:</strong>
            <?php foreach ($conversations as $c): ?>
                <a href="messages.php?user_id=<?= $c['id'] ?>" class="<?= $target_id == $c['id'] ? 'active' : '' ?>"> <?= htmlspecialchars($c['name']) ?> </a>
            <?php endforeach; ?>
        </div>
        <?php if ($target_id && isset($target_name)): ?>
            <h3 style="color:#2563eb;">Chat with <?= htmlspecialchars($target_name) ?></h3>
            <div class="chat-history">
                <?php foreach ($chat as $m): ?>
                    <div class="msg<?= $m['sender_id'] == $user_id ? ' me' : '' ?>">
                        <div class="bubble">
                            <?= nl2br(htmlspecialchars($m['message'])) ?>
                            <div style="font-size:0.8em;color:#888;">
                                <?= date('M d, H:i', strtotime($m['sent_at'])) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <form method="post" style="display:flex;gap:1rem;">
                <input type="hidden" name="to_id" value="<?= $target_id ?>">
                <textarea name="message" rows="2" required style="flex:1;border-radius:1rem;padding:0.7rem;"></textarea>
                <button type="submit" style="background:#2563eb;color:#fff;border:none;padding:0.7rem 1.5rem;border-radius:1rem;">Send</button>
            </form>
        <?php else: ?>
            <p>Select a conversation or start a new one from a user profile or job details page.</p>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 