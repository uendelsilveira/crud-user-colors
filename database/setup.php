<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025 03:28:16
*/


if (!defined('DB_PATH')) {
    define('DB_PATH', __DIR__ . '/db.sqlite');
}

// Create direct PDO connection (avoid loading Database class that might trigger loops)
try {
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

$pdo->exec('DROP TABLE IF EXISTS user_colors');
$pdo->exec('DROP TABLE IF EXISTS users');
$pdo->exec('DROP TABLE IF EXISTS colors');
$pdo->exec('DROP TABLE IF EXISTS admins');

$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS colors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL UNIQUE,
    hex_color VARCHAR(7) DEFAULT \'#4f46e5\',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS user_colors (
    user_id INTEGER,
    color_id INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (color_id) REFERENCES colors(id),
    PRIMARY KEY (user_id, color_id)
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)');

$users = [
    ['name' => 'João Maria', 'email' => 'joao.maria@mail.com'],
];

foreach ($users as $user) {
    $stmt = $pdo->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');
    $stmt->execute($user);
}

$colors = [
    ['name' => 'Blue', 'hex_color' => '#3b82f6'],
];

foreach ($colors as $color) {
    $stmt = $pdo->prepare('INSERT INTO colors (name, hex_color) VALUES (:name, :hex_color)');
    $stmt->execute($color);
}

$userColors = [
    ['user_id' => 1, 'color_id' => 1],
];

foreach ($userColors as $userColor) {
    $stmt = $pdo->prepare('INSERT INTO user_colors (user_id, color_id) VALUES (:user_id, :color_id)');
    $stmt->execute($userColor);
}

$defaultAdmin = [
    'username' => 'Uendel',
    'email' => 'uendel@admin.com',
    'password_hash' => password_hash('admin123', PASSWORD_BCRYPT)
];

$stmt = $pdo->prepare('INSERT INTO admins (username, email, password_hash) VALUES (:username, :email, :password_hash)');
$stmt->execute($defaultAdmin);

echo '<div class="alert alert-success">Database created successfully!</div>';
//echo '<div class="alert alert-info">Default admin created - Email: uendel@admin.com | Password: admin123</div>';
