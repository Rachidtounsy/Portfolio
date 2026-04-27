<?php
// config/db.php
$host = '127.0.0.1';
$db   = 'portfolio_db';
$user = 'root'; // default XAMPP/WAMP user
$pass = '';     // default XAMPP/WAMP password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Basic error handling for database connection
    die("Database connection failed: " . $e->getMessage());
}
?>
