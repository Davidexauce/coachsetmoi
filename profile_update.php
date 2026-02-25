<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

$userId = (int) $_SESSION['user_id'];
$redirect = 'profile.php';

// Mise à jour des infos personnelles
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'profile') {
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $address   = trim($_POST['address'] ?? '');
        $username  = trim($_POST['username'] ?? '');

        if (!$email) {
            header('Location: profile.php?error=champs');
            exit();
        }

        // Garder le username actuel si vide (champ NOT NULL)
        if ($username === '') {
            $cur = $pdo->prepare('SELECT username FROM site_users WHERE id = ?');
            $cur->execute([$userId]);
            $row = $cur->fetch(PDO::FETCH_ASSOC);
            $username = $row ? $row['username'] : $email;
        }

        // Vérifier que l'email n'est pas déjà pris par un autre utilisateur
        $stmt = $pdo->prepare('SELECT id FROM site_users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            header('Location: profile.php?error=email_pris');
            exit();
        }

        $stmt = $pdo->prepare('UPDATE site_users SET first_name = ?, last_name = ?, email = ?, address = ?, username = ? WHERE id = ?');
        if ($stmt->execute([$firstName, $lastName, $email, $address, $username, $userId])) {
            header('Location: profile.php?updated=1');
        } else {
            header('Location: profile.php?error=save');
        }
        exit();
    }

    if ($_POST['action'] === 'password') {
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['new_password_confirm'] ?? '';

        if (!$current || !$new || !$confirm) {
            header('Location: profile.php?error=pwd_champs');
            exit();
        }
        if ($new !== $confirm) {
            header('Location: profile.php?error=pwd_confirm');
            exit();
        }
        if (strlen($new) < 6) {
            header('Location: profile.php?error=pwd_length');
            exit();
        }

        $stmt = $pdo->prepare('SELECT password FROM site_users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || !password_verify($current, $user['password'])) {
            header('Location: profile.php?error=pwd_wrong');
            exit();
        }

        $hash = password_hash($new, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('UPDATE site_users SET password = ? WHERE id = ?');
        if ($stmt->execute([$hash, $userId])) {
            header('Location: profile.php?pwd_updated=1');
        } else {
            header('Location: profile.php?error=save');
        }
        exit();
    }
}

header('Location: profile.php');
exit();
