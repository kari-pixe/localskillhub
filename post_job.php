<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'employer') {
    header('Location: login.html');
    exit;
}
require_once 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $skill = $_POST['skill'] ?? '';
    $location = $_POST['location'] ?? '';
    $salary = $_POST['salary'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $job_type = $_POST['job_type'] ?? '';
    $category = $_POST['category'] ?? '';
    if ($title && $description && $skill && $location && $salary && $experience && $job_type && $category) {
        $stmt = $pdo->prepare('INSERT INTO jobs (employer_id, title, description, skill, location, salary, experience, job_type, category) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $title, $description, $skill, $location, $salary, $experience, $job_type, $category]);
        $message = 'Job posted successfully!';
        // Send job alert emails to matching subscribers
        $job_id = $pdo->lastInsertId();
        $job_stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ?');
        $job_stmt->execute([$job_id]);
        $job = $job_stmt->fetch();
        $sub_stmt = $pdo->prepare('SELECT * FROM job_alert_subscribers WHERE (? = "" OR keywords LIKE CONCAT("%", ?, "%")) AND (? = "" OR location LIKE CONCAT("%", ?, "%"))');
        $sub_stmt->execute([$job['skill'], $job['skill'], $job['location'], $job['location']]);
        $subscribers = $sub_stmt->fetchAll();
        if ($subscribers) {
            require_once 'phpmailer/PHPMailer.php';
            require_once 'phpmailer/SMTP.php';
            require_once 'phpmailer/Exception.php';
            foreach ($subscribers as $sub) {
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'bhosalekarina333@gmail.com';
                    $mail->Password = 'wkom bjqz ofml excm';
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;
                    $mail->setFrom('bhosalekarina333@gmail.com', 'Local Skill Hub');
                    $mail->addAddress($sub['contact']);
                    $mail->isHTML(true);
                    $mail->Subject = 'New Job Alert: ' . $job['title'];
                    $mail->Body = '<h3>A new job matching your preferences has been posted!</h3>' .
                        '<p><b>Title:</b> ' . htmlspecialchars($job['title']) . '<br>' .
                        '<b>Skill:</b> ' . htmlspecialchars($job['skill']) . '<br>' .
                        '<b>Location:</b> ' . htmlspecialchars($job['location']) . '<br>' .
                        '<b>Description:</b> ' . nl2br(htmlspecialchars($job['description'])) . '</p>';
                    $mail->send();
                } catch (Exception $e) {
                    // Optionally log errors
                }
            }
        }
    } else {
        $message = 'All fields are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - Local Skill Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Post a Job</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <form method="post" class="form-container">
            <input type="text" name="title" placeholder="Job Title" required>
            <input type="text" name="skill" placeholder="Required Skill" required>
            <input type="text" name="location" placeholder="Location" required>
            <input type="text" name="salary" placeholder="Salary (e.g. 20000-30000/month)" required>
            <input type="text" name="experience" placeholder="Experience Required (e.g. 2+ years)" required>
            <select name="job_type" required>
                <option value="">Select Job Type</option>
                <option value="Full-time">Full-time</option>
                <option value="Part-time">Part-time</option>
                <option value="Contract">Contract</option>
                <option value="Internship">Internship</option>
            </select>
            <input type="text" name="category" placeholder="Category (e.g. IT, Construction)" required>
            <textarea name="description" placeholder="Job Description" required></textarea>
            <button type="submit">Post Job</button>
        </form>
        <div><?= htmlspecialchars($message) ?></div>
    </main>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 