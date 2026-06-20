<?php
require_once 'db.php';

// Static feedback (previous feedback)
echo '<div class="row g-4 justify-content-center">';
echo '<div class="col-md-4">
    <div class="p-3 rounded-4" style="background:linear-gradient(120deg,#e0f7fa 60%,#e3eaff 100%);box-shadow:0 2px 8px #2563eb22;">
        <p>"I found a great electrician job in my town within days! The platform is easy to use and really works."</p>
        <div class="fw-bold" style="color:#14b8a6;">- Ramesh, Worker</div>
    </div>
</div>';
echo '<div class="col-md-4">
    <div class="p-3 rounded-4" style="background:linear-gradient(120deg,#e3eaff 60%,#fbbf24 100%);box-shadow:0 2px 8px #2563eb22;">
        <p>"We hired a verified plumber for our business. The process was smooth and the worker was skilled and reliable."</p>
        <div class="fw-bold" style="color:#2563eb;">- Priya, Employer</div>
    </div>
</div>';
echo '<div class="col-md-4">
    <div class="p-3 rounded-4" style="background:linear-gradient(120deg,#fbbf24 60%,#e0f7fa 100%);box-shadow:0 2px 8px #2563eb22;">
        <p>"Thanks to Local Skill Hub, I got my first tailoring job and now have regular clients!"</p>
        <div class="fw-bold" style="color:#fbbf24;">- Sunita, Worker</div>
    </div>
</div>';

// Fetch feedback from database
$stmt = $pdo->query('SELECT name, role, story FROM feedback ORDER BY created_at DESC');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $roleColor = $row['role'] === 'worker' ? '#14b8a6' : '#2563eb';
    echo '<div class="col-md-4">
        <div class="p-3 rounded-4" style="background:linear-gradient(120deg,#e0f7fa 60%,#e3eaff 100%);box-shadow:0 2px 8px #2563eb22;">
            <p>"' . htmlspecialchars($row['story']) . '"</p>
            <div class="fw-bold" style="color:' . $roleColor . ';">- ' . htmlspecialchars($row['name']) . ', ' . ucfirst($row['role']) . '</div>
        </div>
    </div>';
}
echo '</div>'; 