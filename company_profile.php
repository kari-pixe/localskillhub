<?php
require_once 'db.php';
$company_id = $_GET['id'] ?? null;
if (!$company_id) {
    echo '<p>Company not found.</p>';
    exit;
}
$stmt = $pdo->prepare('SELECT companies.*, users.location, users.phone FROM companies JOIN users ON companies.user_id = users.id WHERE companies.id = ?');
$stmt->execute([$company_id]);
$company = $stmt->fetch();
if (!$company) {
    echo '<p>Company not found.</p>';
    exit;
}
// Fetch jobs posted by this company
$jobs_stmt = $pdo->prepare('SELECT * FROM jobs WHERE employer_id = ? ORDER BY posted_at DESC');
$jobs_stmt->execute([$company['user_id']]);
$jobs = $jobs_stmt->fetchAll();

// Fetch company reviews and average ratings
$review_stmt = $pdo->prepare('SELECT r.*, u.name as worker_name FROM company_reviews r JOIN users u ON r.worker_id = u.id WHERE r.company_id = ? ORDER BY r.created_at DESC');
$review_stmt->execute([$company_id]);
$reviews = $review_stmt->fetchAll();
$avg_stmt = $pdo->prepare('SELECT AVG(rating_culture) as avg_culture, AVG(rating_ceo) as avg_ceo, AVG(rating_growth) as avg_growth FROM company_reviews WHERE company_id = ?');
$avg_stmt->execute([$company_id]);
$avg = $avg_stmt->fetch();

// Fetch salary insights
$salary_stmt = $pdo->prepare('SELECT role, AVG(salary_amount) as avg_salary, currency, AVG(experience_years) as avg_exp, COUNT(*) as count FROM company_salaries WHERE company_id = ? GROUP BY role, currency');
$salary_stmt->execute([$company_id]);
$salaries = $salary_stmt->fetchAll();

// Fetch interview questions
$interview_stmt = $pdo->prepare('SELECT i.*, u.name as worker_name FROM company_interviews i JOIN users u ON i.worker_id = u.id WHERE i.company_id = ? ORDER BY i.created_at DESC');
$interview_stmt->execute([$company_id]);
$interviews = $interview_stmt->fetchAll();

// Handle review submission (worker)
session_start();
$can_review = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['type']) && $_SESSION['type'] === 'worker') {
    $check_review = $pdo->prepare('SELECT id FROM company_reviews WHERE company_id = ? AND worker_id = ?');
    $check_review->execute([$company_id, $_SESSION['user_id']]);
    $can_review = $check_review->rowCount() === 0;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review']) && $can_review) {
        $rating_culture = intval($_POST['rating_culture']);
        $rating_ceo = intval($_POST['rating_ceo']);
        $rating_growth = intval($_POST['rating_growth']);
        $review_text = $_POST['review_text'] ?? '';
        $insert = $pdo->prepare('INSERT INTO company_reviews (company_id, worker_id, rating_culture, rating_ceo, rating_growth, review_text) VALUES (?, ?, ?, ?, ?, ?)');
        $insert->execute([$company_id, $_SESSION['user_id'], $rating_culture, $rating_ceo, $rating_growth, $review_text]);
        header('Location: company_profile.php?id=' . $company_id);
        exit;
    }
}
// Handle employer response to reviews
if (isset($_SESSION['user_id']) && isset($_SESSION['type']) && $_SESSION['type'] === 'employer' && $company['user_id'] == $_SESSION['user_id']) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['respond_review'], $_POST['review_id'])) {
        $response = $_POST['employer_response'] ?? '';
        $review_id = intval($_POST['review_id']);
        $update = $pdo->prepare('UPDATE company_reviews SET employer_response = ? WHERE id = ?');
        $update->execute([$response, $review_id]);
        header('Location: company_profile.php?id=' . $company_id);
        exit;
    }
}
// Handle salary submission
if (isset($_SESSION['user_id']) && isset($_SESSION['type']) && $_SESSION['type'] === 'worker') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_salary'])) {
        $role = $_POST['salary_role'] ?? '';
        $amount = floatval($_POST['salary_amount']);
        $currency = $_POST['salary_currency'] ?? 'INR';
        $exp = floatval($_POST['salary_experience']);
        if ($role && $amount > 0) {
            $insert = $pdo->prepare('INSERT INTO company_salaries (company_id, worker_id, role, salary_amount, currency, experience_years) VALUES (?, ?, ?, ?, ?, ?)');
            $insert->execute([$company_id, $_SESSION['user_id'], $role, $amount, $currency, $exp]);
            header('Location: company_profile.php?id=' . $company_id);
            exit;
        }
    }
    // Handle interview submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_interview'])) {
        $role = $_POST['interview_role'] ?? '';
        $questions = $_POST['interview_questions'] ?? '';
        $experience = $_POST['interview_experience'] ?? '';
        if ($role && ($questions || $experience)) {
            $insert = $pdo->prepare('INSERT INTO company_interviews (company_id, worker_id, role, questions, experience_text) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([$company_id, $_SESSION['user_id'], $role, $questions, $experience]);
            header('Location: company_profile.php?id=' . $company_id);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($company['name']) ?> - Company Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><?= htmlspecialchars($company['name']) ?> - Company Profile</h1>
        <nav>
            <a href="index.html">Home</a>
            <a href="jobs.php">Find Jobs</a>
        </nav>
    </header>
    <main>
        <div class="form-container employer">
            <h2><?= htmlspecialchars($company['name']) ?></h2>
            <p><strong>Location:</strong> <?= htmlspecialchars($company['location']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($company['phone']) ?></p>
            <p><strong>Mission:</strong> <?= nl2br(htmlspecialchars($company['mission'])) ?></p>
            <p><strong>Culture:</strong> <?= nl2br(htmlspecialchars($company['culture'])) ?></p>
            <p><strong>Values:</strong> <?= nl2br(htmlspecialchars($company['values'])) ?></p>
            <p><strong>Benefits:</strong> <?= nl2br(htmlspecialchars($company['benefits'])) ?></p>
            <p><strong>Website:</strong> <a href="<?= htmlspecialchars($company['website']) ?>" target="_blank">Visit</a></p>
            <h3>Jobs Posted by <?= htmlspecialchars($company['name']) ?></h3>
            <?php if ($jobs): ?>
                <ul>
                <?php foreach ($jobs as $job): ?>
                    <li><a href="job_details.php?id=<?= $job['id'] ?>"><?= htmlspecialchars($job['title']) ?></a> (<?= htmlspecialchars($job['location']) ?>)</li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No jobs posted yet.</p>
            <?php endif; ?>
            <h3>Company Ratings & Reviews</h3>
            <div style="background:#f4f7fb;padding:1rem;border-radius:1rem;margin-bottom:1rem;">
                <p><strong>Culture:</strong> <?= $avg['avg_culture'] ? number_format($avg['avg_culture'],1) : 'N/A' ?> / 5
                | <strong>CEO:</strong> <?= $avg['avg_ceo'] ? number_format($avg['avg_ceo'],1) : 'N/A' ?> / 5
                | <strong>Growth:</strong> <?= $avg['avg_growth'] ? number_format($avg['avg_growth'],1) : 'N/A' ?> / 5</p>
            </div>
            <?php if ($can_review): ?>
            <form method="post" style="background:#e3eaff;padding:1rem;border-radius:1rem;margin-bottom:1rem;">
                <h4>Leave a Review</h4>
                <label>Culture: <input type="number" name="rating_culture" min="1" max="5" required></label>
                <label>CEO: <input type="number" name="rating_ceo" min="1" max="5" required></label>
                <label>Growth: <input type="number" name="rating_growth" min="1" max="5" required></label>
                <textarea name="review_text" placeholder="Share your experience..." rows="2"></textarea>
                <button type="submit" name="submit_review">Submit Review</button>
            </form>
            <?php endif; ?>
            <?php if ($reviews): ?>
                <ul>
                <?php foreach ($reviews as $r): ?>
                    <li style="margin-bottom:1rem;">
                        <strong><?= htmlspecialchars($r['worker_name']) ?></strong> (<?= date('Y-m-d', strtotime($r['created_at'])) ?>):<br>
                        <span>Culture: <?= $r['rating_culture'] ?>/5 | CEO: <?= $r['rating_ceo'] ?>/5 | Growth: <?= $r['rating_growth'] ?>/5</span><br>
                        <span><?= nl2br(htmlspecialchars($r['review_text'])) ?></span>
                        <?php if ($r['employer_response']): ?>
                            <div style="background:#e0f7fa;padding:0.5rem;border-radius:0.5rem;margin-top:0.5rem;"><strong>Employer Response:</strong> <?= nl2br(htmlspecialchars($r['employer_response'])) ?></div>
                        <?php elseif (isset($_SESSION['user_id']) && isset($_SESSION['type']) && $_SESSION['type'] === 'employer' && $company['user_id'] == $_SESSION['user_id']): ?>
                            <form method="post" style="margin-top:0.5rem;">
                                <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
                                <textarea name="employer_response" placeholder="Respond to this review..." rows="1"></textarea>
                                <button type="submit" name="respond_review">Respond</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No reviews yet.</p>
            <?php endif; ?>
            <h3>Salary Insights</h3>
            <div style="background:#f4f7fb;padding:1rem;border-radius:1rem;margin-bottom:1rem;">
                <?php if ($salaries): ?>
                    <table style="width:100%;border-collapse:collapse;">
                        <tr><th>Role</th><th>Avg. Salary</th><th>Avg. Experience</th><th>Reports</th></tr>
                        <?php foreach ($salaries as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['role']) ?></td>
                                <td><?= number_format($s['avg_salary'], 0) ?> <?= htmlspecialchars($s['currency']) ?></td>
                                <td><?= $s['avg_exp'] ? number_format($s['avg_exp'],1) . ' yrs' : 'N/A' ?></td>
                                <td><?= $s['count'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No salary data yet.</p>
                <?php endif; ?>
            </div>
            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['type']) && $_SESSION['type'] === 'worker'): ?>
            <form method="post" style="background:#e3eaff;padding:1rem;border-radius:1rem;margin-bottom:1rem;">
                <h4>Share Your Salary</h4>
                <input type="text" name="salary_role" placeholder="Role (e.g. Electrician)" required>
                <input type="number" name="salary_amount" placeholder="Monthly Salary" min="0" required>
                <input type="text" name="salary_currency" value="INR" style="width:80px;" required>
                <input type="number" step="0.1" name="salary_experience" placeholder="Years of Experience" min="0">
                <button type="submit" name="submit_salary">Submit Salary</button>
            </form>
            <?php endif; ?>
            <h3>Interview Questions & Experiences</h3>
            <div style="background:#f4f7fb;padding:1rem;border-radius:1rem;margin-bottom:1rem;">
                <?php if ($interviews): ?>
                    <ul>
                    <?php foreach ($interviews as $i): ?>
                        <li style="margin-bottom:1rem;">
                            <strong><?= htmlspecialchars($i['worker_name']) ?></strong> (<?= htmlspecialchars($i['role']) ?>):<br>
                            <?php if ($i['questions']): ?><em>Questions:</em> <?= nl2br(htmlspecialchars($i['questions'])) ?><br><?php endif; ?>
                            <?php if ($i['experience_text']): ?><em>Experience:</em> <?= nl2br(htmlspecialchars($i['experience_text'])) ?><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No interview data yet.</p>
                <?php endif; ?>
            </div>
            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['type']) && $_SESSION['type'] === 'worker'): ?>
            <form method="post" style="background:#e3eaff;padding:1rem;border-radius:1rem;margin-bottom:1rem;">
                <h4>Share Your Interview Experience</h4>
                <input type="text" name="interview_role" placeholder="Role (e.g. Plumber)" required>
                <textarea name="interview_questions" placeholder="Questions asked in interview..."></textarea>
                <textarea name="interview_experience" placeholder="Describe your interview experience..."></textarea>
                <button type="submit" name="submit_interview">Submit Interview Experience</button>
            </form>
            <?php endif; ?>
        </div>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 