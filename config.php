<?php
/**
 * Base de données locale SQLite (fichier dans le projet, aucun serveur à lancer).
 */

$dataDir = __DIR__ . '/data';
$dbPath = $dataDir . '/coach_application.sqlite';

if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Impossible d\'ouvrir la base de données : ' . $e->getMessage());
}

// Création des tables si elles n'existent pas
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role TEXT NOT NULL CHECK(role IN ('coach', 'membre')),
    phone VARCHAR(20),
    bio TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");
$pdo->exec("CREATE TABLE IF NOT EXISTS site_users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    address TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");
$pdo->exec("CREATE TABLE IF NOT EXISTS reservations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    sport VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    time TEXT NOT NULL,
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES site_users(id)
)");

// Migration : colonnes profil pour site_users (si table déjà existante)
$cols = ['first_name' => 'VARCHAR(100)', 'last_name' => 'VARCHAR(100)', 'address' => 'TEXT'];
foreach ($cols as $col => $type) {
    try {
        $pdo->exec("ALTER TABLE site_users ADD COLUMN {$col} {$type}");
    } catch (PDOException $e) {
        // Colonne déjà présente
    }
}
