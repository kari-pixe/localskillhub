<?php
// db.php - Database connection
// IMPORTANT: If your MySQL root user has a password, set it below.
// For XAMPP default, password is usually empty ('').
// If you set a password for root, put it in the line below.
$host = 'localhost';
$db   = 'localskillhub';
$user = 'root'; // Change as needed
$pass = '';     // Change as needed, e.g. 'mypassword'
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Show a clear error for debugging
    exit('Database connection failed: ' . $e->getMessage());
}
?> 