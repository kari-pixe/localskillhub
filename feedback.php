<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback & Success Stories - Local Skill Hub</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background:#f4f7fb;">
    <header style="background:linear-gradient(90deg,#2563eb 60%,#14b8a6 100%);color:#fff;padding:2rem 0 1.2rem 0;text-align:center;border-bottom-left-radius:1.5rem;border-bottom-right-radius:1.5rem;">
        <h1><i class="fa-solid fa-comments"></i> Feedback & Success Stories</h1>
        <nav style="margin-top:1rem;">
            <a href="index.html" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;"><i class="fa-solid fa-house"></i> Home</a>
            <a href="jobs.php" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;"><i class="fa-solid fa-briefcase"></i> Find Jobs</a>
            <a href="login.html" style="color:#fff;margin:0 1.2rem;font-weight:600;text-decoration:none;"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
        </nav>
    </header>
    <main class="container my-5">
        <!-- Feedback Submission Form -->
        <div class="bg-white p-4 rounded-4 shadow mb-5" style="max-width:700px;margin:auto;">
            <h3 class="mb-3" style="color:#2563eb;font-weight:700;">Share Your Story or Feedback</h3>
            <form method="post" action="submit_feedback.php">
                <div class="mb-3">
                    <label class="form-label">Your Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">You are a</label>
                    <select name="role" class="form-select" required>
                        <option value="worker">Worker</option>
                        <option value="employer">Employer</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Your Story / Feedback</label>
                    <textarea name="story" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Feedback</button>
            </form>
        </div>
        <div class="bg-white p-4 rounded-4 shadow-lg mb-5" style="max-width:900px;margin:auto;">
            <h2 class="mb-4 text-center" style="color:#2563eb;font-weight:800;">What Our Users Say</h2>
            <?php include 'show_feedback.php'; ?>
        </div>
    </main>
    <footer>
        <p>&copy; 2024 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 