<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
require_once 'db.php';
$user_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $location = $_POST['location'] ?? '';
    $skills = $_POST['skills'] ?? '';
    $stmt = $pdo->prepare('UPDATE users SET name = ?, phone = ?, location = ?, skills = ? WHERE id = ?');
    $stmt->execute([$name, $phone, $location, $skills, $user_id]);
    $message = 'Profile updated!';
    $user['name'] = $name;
    $user['phone'] = $phone;
    $user['location'] = $location;
    $user['skills'] = $skills;
}
$is_own_profile = (!isset($_GET['id']) || intval($_GET['id']) == $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Local Skill Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Profile</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <?php if ($is_own_profile): ?>
            <?php if ($user['type'] === 'worker'): ?>
                <div class="form-container worker">
                    <h2><?= htmlspecialchars($user['name']) ?>'s Profile</h2>
                    <p><strong>Skills:</strong> <?= htmlspecialchars($user['skills']) ?></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($user['location']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
                    <!-- Add verification badge if available -->
                    <form method="post">
                        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" placeholder="Full Name" required>
                        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" placeholder="Phone">
                        <input type="text" name="location" value="<?= htmlspecialchars($user['location']) ?>" placeholder="Location">
                        <input type="text" name="skills" value="<?= htmlspecialchars($user['skills']) ?>" placeholder="Skills">
                        <button type="submit">Update Profile</button>
                    </form>
                </div>
            <?php elseif ($user['type'] === 'employer'): ?>
                <div class="form-container employer">
                    <h2><?= htmlspecialchars($user['name']) ?> (Employer)</h2>
                    <p><strong>Location:</strong> <?= htmlspecialchars($user['location']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
                    <h3>Company Profile</h3>
                    <?php
                    // Fetch or create company profile
                    $company_stmt = $pdo->prepare('SELECT * FROM companies WHERE user_id = ?');
                    $company_stmt->execute([$user_id]);
                    $company = $company_stmt->fetch();
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['company_profile'])) {
                        $name = $_POST['company_name'] ?? $user['name'];
                        $mission = $_POST['mission'] ?? '';
                        $culture = $_POST['culture'] ?? '';
                        $values = $_POST['values'] ?? '';
                        $benefits = $_POST['benefits'] ?? '';
                        $website = $_POST['website'] ?? '';
                        if ($company) {
                            $update = $pdo->prepare('UPDATE companies SET name=?, mission=?, culture=?, values=?, benefits=?, website=? WHERE id=?');
                            $update->execute([$name, $mission, $culture, $values, $benefits, $website, $company['id']]);
                        } else {
                            $insert = $pdo->prepare('INSERT INTO companies (user_id, name, mission, culture, values, benefits, website) VALUES (?, ?, ?, ?, ?, ?, ?)');
                            $insert->execute([$user_id, $name, $mission, $culture, $values, $benefits, $website]);
                        }
                        header('Location: profile.php');
                        exit;
                    }
                    // Refresh company info after update/insert
                    $company_stmt->execute([$user_id]);
                    $company = $company_stmt->fetch();
                    ?>
                    <?php if ($company): ?>
                        <div style="background:#e0f7fa;padding:1rem;border-radius:1rem;margin-bottom:1rem;">
                            <h4><?= htmlspecialchars($company['name']) ?></h4>
                            <p><strong>Mission:</strong> <?= nl2br(htmlspecialchars($company['mission'])) ?></p>
                            <p><strong>Culture:</strong> <?= nl2br(htmlspecialchars($company['culture'])) ?></p>
                            <p><strong>Values:</strong> <?= nl2br(htmlspecialchars($company['values'])) ?></p>
                            <p><strong>Benefits:</strong> <?= nl2br(htmlspecialchars($company['benefits'])) ?></p>
                            <p><strong>Website:</strong> <a href="<?= htmlspecialchars($company['website']) ?>" target="_blank">Visit</a></p>
                        </div>
                    <?php endif; ?>
                    <form method="post" style="margin-bottom:2rem;">
                        <input type="hidden" name="company_profile" value="1">
                        <input type="text" name="company_name" placeholder="Company Name" value="<?= htmlspecialchars($company['name'] ?? $user['name']) ?>" required>
                        <textarea name="mission" placeholder="Mission" rows="2"><?= htmlspecialchars($company['mission'] ?? '') ?></textarea>
                        <textarea name="culture" placeholder="Culture" rows="2"><?= htmlspecialchars($company['culture'] ?? '') ?></textarea>
                        <textarea name="values" placeholder="Values" rows="2"><?= htmlspecialchars($company['values'] ?? '') ?></textarea>
                        <textarea name="benefits" placeholder="Benefits (health insurance, paid leave, etc.)" rows="2"><?= htmlspecialchars($company['benefits'] ?? '') ?></textarea>
                        <input type="url" name="website" placeholder="Company Website" value="<?= htmlspecialchars($company['website'] ?? '') ?>">
                        <button type="submit">Save Company Profile</button>
                    </form>
                    <h3>Jobs Posted</h3>
                    <?php
                    $jobs_stmt = $pdo->prepare('SELECT * FROM jobs WHERE employer_id = ? ORDER BY posted_at DESC');
                    $jobs_stmt->execute([$user_id]);
                    $jobs = $jobs_stmt->fetchAll();
                    if ($jobs): ?>
                        <ul>
                        <?php foreach ($jobs as $job): ?>
                            <li>
                                <?= htmlspecialchars($job['title']) ?> (<?= htmlspecialchars($job['location']) ?>)
                                <form action="delete_job.php" method="post" style="display:inline; margin-left:10px;" onsubmit="return confirm('Are you sure you want to delete this job?');">
                                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                                    <button type="submit" style="background:#e3342f;color:#fff;border:none;padding:0.3rem 0.8rem;border-radius:0.5rem;cursor:pointer;">Delete</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No jobs posted yet.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div><?= htmlspecialchars($message) ?></div>
        <?php else: ?>
            <!-- Public profile view for other users -->
            <div class="form-container">
                <h2><?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars(ucfirst($user['type'])) ?>)</h2>
                <p><strong>Location:</strong> <?= htmlspecialchars($user['location']) ?></p>
                <?php if ($user['type'] === 'worker'): ?>
                    <p><strong>Skills:</strong> <?= htmlspecialchars($user['skills']) ?></p>
                <?php endif; ?>
                <?php if (
                    ($_SESSION['type'] === 'employer' && $user['type'] === 'worker') ||
                    ($_SESSION['type'] === 'worker' && $user['type'] === 'employer')
                ): ?>
                    <a href="messages.php?user_id=<?= $user['id'] ?>" class="btn btn-primary" style="margin-bottom:1rem;">Message</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 