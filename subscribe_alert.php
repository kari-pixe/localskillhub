<?php
// Load Composer's autoloader or include PHPMailer manually if not using Composer
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact = $_POST['contact'] ?? '';
    $keywords = $_POST['keywords'] ?? '';
    $location = $_POST['location'] ?? '';

    if ($contact) {
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Your SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'bhosalekarina333@gmail.com'; // Your Gmail address
            $mail->Password = 'wkom bjqz ofml excm'; // App password (not your Gmail password)
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('bhosalekarina333@gmail.com', 'Local Skill Hub');
            $mail->addAddress($contact); // Send to subscriber
            // $mail->addAddress('admin@example.com'); // Or send to admin

            $mail->isHTML(true);
            $mail->Subject = 'Job Alert Subscription Confirmation';
            $mail->Body = '<h3>Thank you for subscribing to job alerts!</h3>' .
                '<p><b>Keywords:</b> ' . htmlspecialchars($keywords) . '<br>' .
                '<b>Location:</b> ' . htmlspecialchars($location) . '</p>' .
                '<p>You will receive alerts for new jobs matching your preferences.</p>';

            $mail->send();
            // Save subscription to database
            require 'db.php';
            $stmt = $pdo->prepare('INSERT INTO job_alert_subscribers (contact, keywords, location) VALUES (?, ?, ?)');
            $stmt->execute([$contact, $keywords, $location]);
            $msg = 'Thank you for subscribing! You will receive job alerts for matching jobs.';
        } catch (Exception $e) {
            $msg = 'Subscription failed. Mailer Error: ' . $mail->ErrorInfo;
        }
    } else {
        $msg = 'Please enter a valid email address or WhatsApp number.';
    }
} else {
    $msg = 'Invalid request.';
}
// Simple thank you page
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container" style="text-align:center;max-width:500px;margin:auto;">
        <h2>Job Alert Subscription</h2>
        <p><?= htmlspecialchars($msg) ?></p>
        <a href="job_alerts.html" class="btn">Back to Job Alerts</a>
    </div>
</body>
</html> 