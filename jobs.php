<?php
require_once 'db.php';
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$job_type = $_GET['job_type'] ?? '';

$sql = 'SELECT jobs.*, users.name AS employer_name FROM jobs JOIN users ON jobs.employer_id = users.id WHERE (jobs.title LIKE ? OR jobs.skill LIKE ? OR jobs.location LIKE ?)';
$params = ["%$search%", "%$search%", "%$search%"];
if ($category) {
    $sql .= ' AND jobs.category = ?';
    $params[] = $category;
}
if ($job_type) {
    $sql .= ' AND jobs.job_type = ?';
    $params[] = $job_type;
}
$sql .= ' ORDER BY jobs.posted_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll();

// Fetch unique categories and job types for filters
$cat_stmt = $pdo->query('SELECT DISTINCT category FROM jobs WHERE category IS NOT NULL AND category != ""');
$categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
$type_stmt = $pdo->query('SELECT DISTINCT job_type FROM jobs WHERE job_type IS NOT NULL AND job_type != ""');
$job_types = $type_stmt->fetchAll(PDO::FETCH_COLUMN);

// Before rendering jobs, fetch all companies for mapping employer_id to company_id
$company_map = [];
$company_stmt = $pdo->query('SELECT id, user_id, name FROM companies');
foreach ($company_stmt as $c) {
    $company_map[$c['user_id']] = $c['id'];
}

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Jobs - Local Skill Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Find Jobs</h1>
        <form method="get" class="search-form">
            <input type="text" name="search" placeholder="Search by title, skill, or location" value="<?= htmlspecialchars($search) ?>">
            <select name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= $cat == $category ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="job_type">
                <option value="">All Job Types</option>
                <?php foreach ($job_types as $type): ?>
                    <option value="<?= htmlspecialchars($type) ?>" <?= $type == $job_type ? 'selected' : '' ?>><?= htmlspecialchars($type) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
        </form>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.html">Login</a>
                <a href="signup.html">Sign Up</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <section class="job-list">
            <?php if ($jobs): ?>
                <?php foreach ($jobs as $job): ?>
                    <div class="job-card">
                        <h3><?= htmlspecialchars($job['title']) ?></h3>
                        <a href="job_details.php?id=<?= $job['id'] ?>">View Details</a>
                        <p><strong>Skill:</strong> <?= htmlspecialchars($job['skill']) ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
                        <p><strong>Posted by:</strong> <?php if (isset($company_map[$job['employer_id']])): ?>
                            <a href="company_profile.php?id=<?= $company_map[$job['employer_id']] ?>"><?= htmlspecialchars($job['employer_name']) ?></a>
                        <?php else: ?>
                            <?= htmlspecialchars($job['employer_name']) ?>
                        <?php endif; ?></p>
                        <p><strong>Category:</strong> <?= htmlspecialchars($job['category']) ?></p>
                        <p><strong>Job Type:</strong> <?= htmlspecialchars($job['job_type']) ?></p>
                        <p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']) ?></p>
                        <p><strong>Experience:</strong> <?= htmlspecialchars($job['experience']) ?></p>
                        <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                        <form action="apply_job.php" method="post">
                            <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                            <button type="submit">Apply</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No jobs found.</p>
            <?php endif; ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 