<?php

require_once __DIR__ . '/../src/Models/Database.php';

$pdo = \src\Models\Database::getInstance();

$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS colors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL UNIQUE
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS user_colors (
    user_id INTEGER,
    color_id INTEGER,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (color_id) REFERENCES colors(id),
    PRIMARY KEY (user_id, color_id)
)');

$users = [
    ['name' => 'Uendel Silveira', 'email' => 'uendelsc@gmail.com'],
    ['name' => 'John Doe', 'email' => 'john.doe@example.com'],
];

foreach ($users as $user) {
    $stmt = $pdo->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');
    $stmt->execute($user);
}

$colors = [
    ['name' => 'Red'],
    ['name' => 'Green'],
    ['name' => 'Blue'],
    ['name' => 'Yellow'],
    ['name' => 'Purple'],
];

foreach ($colors as $color) {
    $stmt = $pdo->prepare('INSERT INTO colors (name) VALUES (:name)');
    $stmt->execute($color);
}

$userColors = [
    ['user_id' => 1, 'color_id' => 1],
    ['user_id' => 1, 'color_id' => 2],
    ['user_id' => 2, 'color_id' => 3],
];

foreach ($userColors as $userColor) {
    $stmt = $pdo->prepare('INSERT INTO user_colors (user_id, color_id) VALUES (:user_id, :color_id)');
    $stmt->execute($userColor);
}

echo "Database setup complete.\n";
