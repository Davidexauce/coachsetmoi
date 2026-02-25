<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: rejoindre.html');
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = $_POST['role'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$bio = trim($_POST['bio'] ?? '');

if (!in_array($role, ['coach', 'membre'], true)) {
    $role = 'membre';
}

if ($name === '' || $email === '') {
    die('Nom et email sont obligatoires.');
}

try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, role, phone, bio) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $role, $phone ?: null, $bio ?: null]);
} catch (PDOException $e) {
    die('Erreur lors de l\'enregistrement : ' . $e->getMessage());
}

header('Location: rejoindre.html?sent=1');
exit();
