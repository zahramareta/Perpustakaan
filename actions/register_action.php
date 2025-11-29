<?php
require_once __DIR__ . '/../init.php';

// hanya menerima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /register.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $full_name === '' || $password === '') {
    header("Location: /register.php?error=empty");
    exit;
}

// cek username sudah ada
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() > 0) {
    header("Location: /register.php?error=userexists");
    exit;
}

// insert peminjam baru
$stmt = $pdo->prepare("
    INSERT INTO users (username, password, full_name, role, created_at)
    VALUES (?, ?, ?, 'peminjam', NOW())
");
$stmt->execute([$username, $password, $full_name]);

header("Location: /login.php?registered=1");
exit;
