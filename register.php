<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: register.html');
    exit();
}

$username   = trim($_POST['username'] ?? '');
$lastName   = trim($_POST['last_name'] ?? '');
$firstName  = trim($_POST['first_name'] ?? '');
$address    = trim($_POST['address'] ?? '');
$email      = trim($_POST['email'] ?? '');
$password   = $_POST['password'] ?? '';

if (!$username || !$email || !$password || !$lastName || !$firstName) {
    header("Location: register.html?error=3");
    exit();
}

$stmt = $pdo->prepare("SELECT id FROM site_users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    header("Location: register.html?error=1");
    exit();
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO site_users (username, email, password, first_name, last_name, address) VALUES (?, ?, ?, ?, ?, ?)");
if ($stmt->execute([$username, $email, $hash, $firstName, $lastName, $address])) {
    header("Location: login.html");
    exit();
}
header("Location: register.html?error=2");
exit();
