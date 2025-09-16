<?php
$host = "localhost";
$dbname = "lost-portal";
$username = "root";   // তোমার MySQL username
$password = "";       // তোমার MySQL password

try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=lost-portal;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
