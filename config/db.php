<?php
// admin/config/db.php

$host = '127.0.0.1';
$port = '3307'; // Set to 3306 or 3307 depending on your XAMPP MySQL config
$db   = 'spice_hut';
$user = 'root';
$pass = ''; // XAMPP default password is blank

try {
    // MySQL PDO Driver string
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("XAMPP Database connection failed: " . $e->getMessage());
}
?>