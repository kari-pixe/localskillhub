<?php
require_once 'db.php';
session_start();
$job_id = $_GET['id'] ?? null;
if (!$job_id) {
    echo '<p>Job not found.</p>';
    exit;
}
$stmt = $pdo->prepare('SELECT jobs.*, users.name AS employer_name FROM jobs JOIN users ON jobs.employer_id = users.id WHERE jobs.id = ?');
$stmt->execute([$job_id]);
$job = $stmt->fetch();
if (!$job) {
    echo '<p>Job not found.</p>';
    exit;
}
$already_applied = false;
if (isset($_SESSION['user_id']) && $_SESSION['type'] === 'worker') {
    $app_stmt = $pdo->prepare('SELECT * FROM applications WHERE job_id = ? AND worker_id = ?');
    $app_stmt->execute([$job_id, $_SESSION['user_id']]);
    $already_applied = $app_stmt->rowCount() > 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($job['title']) ?> - Job Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><?= htmlspecialchars($job['title']) ?> - Job Details</h1>
        <nav>
            <a href="jobs.php">Back to Jobs</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <div class="job-card">
            <h2><?= htmlspecialchars($job['title']) ?></h2>
            <p><strong>Employer:</strong> <?= htmlspecialchars($job['employer_name']) ?>
                <?php if (isset($job['employer_id']) && isset($_SESSION['user_id']) && $_SESSION['user_id'] != $job['employer_id']): ?>
                    <a href="profile.php?id=<?= $job['employer_id'] ?>" class="btn btn-outline-primary btn-sm" style="margin-left:1rem;">View Employer Profile</a>
                <?php endif; ?>
            </p>
            <p><strong>Skill:</strong> <?= htmlspecialchars($job['skill']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
            <p><strong>Category:</strong> <?= htmlspecialchars($job['category']) ?></p>
            <p><strong>Job Type:</strong> <?= htmlspecialchars($job['job_type']) ?></p>
            <p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']) ?></p>
            <p><strong>Experience:</strong> <?= htmlspecialchars($job['experience']) ?></p>
            <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($job['description'])) ?></p>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['type'] === 'worker'): ?>
                <?php if ($already_applied): ?>
                    <p style="color:green;"><strong>You have already applied to this job.</strong></p>
                <?php else: ?>
                    <form action="apply_job.php" method="post">
                        <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                        <button type="submit">Apply for this Job</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $job['employer_id']): ?>
                <a href="messages.php?user_id=<?= $job['employer_id'] ?>" class="btn btn-primary" style="margin-bottom:1rem;">Message Employer</a>
            <?php endif; ?>
        </div>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 