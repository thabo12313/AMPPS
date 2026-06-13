<?php
/**
 * Database Configuration
 * Uses PDO to prevent SQL Injection (Q10 Requirement)
 */
 $host = 'localhost';
 $dbname = 'hospital_system';
 $username = 'root';
 $password = 'mhlongo29'; // Your AMPPS password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Enable exceptions for secure error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch associative arrays by default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}
?>