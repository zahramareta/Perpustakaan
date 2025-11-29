<?php
// config.php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'perpustakaan';
$DB_USER = 'root';
$DB_PASS = '';

define('FINE_PER_DAY', 1000);

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, $options);
} catch (Exception $e) {
    die('DB Connection failed: ' . $e->getMessage());
}
