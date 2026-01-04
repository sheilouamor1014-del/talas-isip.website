<?php
$host = 'localhost';
$db = 'games';
$user = 'root';      // use your DB username
$pass = '';          // use your DB password ('' if using XAMPP default)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
