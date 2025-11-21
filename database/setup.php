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

require_once __DIR__ . '/../src/Models/Database.php';

$pdo = \src\Models\Database::getInstance();


$pdo->exec('DROP TABLE IF EXISTS user_colors');
$pdo->exec('DROP TABLE IF EXISTS users');
$pdo->exec('DROP TABLE IF EXISTS colors');

$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS colors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL UNIQUE,
    hex_color VARCHAR(7) DEFAULT \'#4f46e5\'
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS user_colors (
    user_id INTEGER,
    color_id INTEGER,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (color_id) REFERENCES colors(id),
    PRIMARY KEY (user_id, color_id)
)');

$users = [
    ['name' => 'Uendel Silveira', 'email' => 'uendel.sivleira@gmail.com'],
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
    ['user_id' => 1, 'color_id' => 3],
];

foreach ($userColors as $userColor) {
    $stmt = $pdo->prepare('INSERT INTO user_colors (user_id, color_id) VALUES (:user_id, :color_id)');
    $stmt->execute($userColor);
}

echo '<div class="alert alert-success">Database created successfully!</div>';
