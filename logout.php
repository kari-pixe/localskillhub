<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out - Local Skill Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container" style="text-align:center;">
        <h2>You have been logged out.</h2>
        <a href="index.html" class="btn">Go to Home</a>
        <a href="login.html" class="btn">Login Again</a>
    </div>
    <footer>
        <p>&copy; 2025 Local Skill Hub. All rights reserved.</p>
    </footer>
</body>
</html> 