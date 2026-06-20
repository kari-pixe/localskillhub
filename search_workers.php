<?php
require_once 'db.php';
$skill = $_GET['skill'] ?? '';
$location = $_GET['location'] ?? '';
$verified = $_GET['verified'] ?? '';

$sql = 'SELECT id, name, phone, location, skills, type FROM users WHERE type = "worker"';
$params = [];
if ($skill) {
    $sql .= ' AND skills LIKE ?';
    $params[] = "%$skill%";
}
if ($location) {
    $sql .= ' AND location LIKE ?';
    $params[] = "%$location%";
}
// If you add a verified field, add filter here
$sql .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$workers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Workers - Local Skill Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Find Skilled Workers</h1>
        <form method="get" class="search-form">
            <input type="text" name="skill" placeholder="Skill (e.g. plumber)" value="<?= htmlspecialchars($skill) ?>">
            <input type="text" name="location" placeholder="Location" value="<?= htmlspecialchars($location) ?>">
            <button type="submit">Search</button>
        </form>
        <nav>
            <a href="index.html">Home</a>
            <a href="jobs.php">Find Jobs</a>
        </nav>
    </header>
    <main>
        <section class="job-list">
            <?php if ($workers): ?>
                <?php foreach ($workers as $worker): ?>
                    <div class="job-card worker">
                        <h3><?= htmlspecialchars($worker['name']) ?></h3>
                        <p><strong>Skills:</strong> <?= htmlspecialchars($worker['skills']) ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($worker['location']) ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($worker['phone']) ?></p>
                        <!-- Add verification badge if available -->
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No workers found.</p>
            <?php endif; ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 