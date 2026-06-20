<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
require_once 'db.php';
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Local Skill Hub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fa-solid fa-house-user"></i> Welcome, <?= htmlspecialchars($user['name']) ?></h1>
        <nav>
            <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a>
            <a href="jobs.php"><i class="fa-solid fa-briefcase"></i> Find Jobs</a>
            <?php if ($user['type'] === 'employer'): ?>
                <a href="post_job.php"><i class="fa-solid fa-plus"></i> Post a Job</a>
            <?php endif; ?>
            <a href="conversations.php"><i class="fa-solid fa-comments"></i> Conversations</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </header>
    <main style="animation:fadeInUp 1.2s;">
        <?php if ($user['type'] === 'worker'): ?>
            <h2><i class="fa-solid fa-briefcase"></i> Jobs You've Applied To</h2>
            <?php
            $applied_stmt = $pdo->prepare('SELECT jobs.*, applications.status, applications.applied_at FROM applications JOIN jobs ON applications.job_id = jobs.id WHERE applications.worker_id = ? ORDER BY applications.applied_at DESC');
            $applied_stmt->execute([$user_id]);
            $applied_jobs = $applied_stmt->fetchAll();
            if ($applied_jobs): ?>
                <ul class="job-list">
                <?php foreach ($applied_jobs as $job): ?>
                    <li class="job-card">
                        <h3><?= htmlspecialchars($job['title']) ?></h3>
                        <p><strong>Status:</strong> <?= htmlspecialchars($job['status']) ?></p>
                        <p><strong>Applied At:</strong> <?= htmlspecialchars($job['applied_at']) ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
                        <p><strong>Category:</strong> <?= htmlspecialchars($job['category']) ?></p>
                        <p><strong>Job Type:</strong> <?= htmlspecialchars($job['job_type']) ?></p>
                        <p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']) ?></p>
                        <p><strong>Experience:</strong> <?= htmlspecialchars($job['experience']) ?></p>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>You haven't applied to any jobs yet.</p>
            <?php endif; ?>
            <a href="jobs.php" class="btn btn-lg btn-gradient d-inline-flex align-items-center mt-4" style="background:linear-gradient(90deg,#2563eb 60%,#14b8a6 100%);color:#fff;font-weight:700;border-radius:2rem;padding:0.9rem 2.2rem;font-size:1.15rem;box-shadow:0 2px 8px #2563eb22;text-decoration:none;gap:0.7rem;transition:background 0.2s,transform 0.2s;">
                <i class="fa-solid fa-magnifying-glass"></i> Browse Jobs
            </a>
        <?php else: ?>
            <h2><i class="fa-solid fa-list"></i> Your Posted Jobs</h2>
            <a href="post_job.php" class="btn"><i class="fa-solid fa-plus"></i> Post a New Job</a>
            <?php
            $posted_stmt = $pdo->prepare('SELECT * FROM jobs WHERE employer_id = ? ORDER BY posted_at DESC');
            $posted_stmt->execute([$user_id]);
            $posted_jobs = $posted_stmt->fetchAll();
            if ($posted_jobs): ?>
                <ul class="job-list">
                <?php foreach ($posted_jobs as $job): ?>
                    <li class="job-card">
                        <h3><?= htmlspecialchars($job['title']) ?></h3>
                        <p><strong>Posted At:</strong> <?= htmlspecialchars($job['posted_at']) ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
                        <p><strong>Category:</strong> <?= htmlspecialchars($job['category']) ?></p>
                        <p><strong>Job Type:</strong> <?= htmlspecialchars($job['job_type']) ?></p>
                        <p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']) ?></p>
                        <p><strong>Experience:</strong> <?= htmlspecialchars($job['experience']) ?></p>
                        <details><summary>View Applications</summary>
                        <?php
                        $app_stmt = $pdo->prepare('SELECT applications.*, users.name, users.email FROM applications JOIN users ON applications.worker_id = users.id WHERE applications.job_id = ?');
                        $app_stmt->execute([$job['id']]);
                        $applications = $app_stmt->fetchAll();
                        if ($applications): ?>
                            <ul>
                            <?php foreach ($applications as $app): ?>
                                <li>
                                    <strong><?= htmlspecialchars($app['name']) ?></strong> (<?= htmlspecialchars($app['email']) ?>) - <em><?= htmlspecialchars($app['status']) ?></em> (Applied: <?= htmlspecialchars($app['applied_at']) ?>)
                                    <a href="profile.php?id=<?= $app['worker_id'] ?>" class="btn btn-outline-primary btn-sm" style="margin-left:0.5rem;">View Worker Profile</a>
                                    <?php if ($app['status'] === 'pending'): ?>
                                        <form action="update_application_status.php" method="post" style="display:inline;">
                                            <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                                            <button type="submit" name="status" value="accepted">Accept</button>
                                            <button type="submit" name="status" value="rejected">Reject</button>
                                        </form>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p>No applications yet.</p>
                        <?php endif; ?>
                        </details>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>You haven't posted any jobs yet.</p>
            <?php endif; ?>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 