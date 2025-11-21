<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025
*/

// Define test constant to prevent setup.php from running during tests
define('PHPUNIT_TEST', true);

// Define test database path
if (!defined('DB_PATH')) {
    define('DB_PATH', __DIR__ . '/../database/test_db.sqlite');
}

// Load composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Load project files
require_once __DIR__ . '/../src/Config.php';
require_once __DIR__ . '/../src/Models/Database.php';

// Reset Database singleton before loading models
$reflection = new \ReflectionClass(\src\Models\Database::class);
$instance = $reflection->getProperty('instance');
$instance->setAccessible(true);
$instance->setValue(null, null);

require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/Color.php';
require_once __DIR__ . '/../src/Models/Admin.php';

// Setup test database
function setupTestDatabase() {
    if (file_exists(DB_PATH)) {
        unlink(DB_PATH);
    }
    
    $pdo = \src\Models\Database::getInstance();
    
    // Create tables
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
}

setupTestDatabase();

// Clean up after tests
register_shutdown_function(function() {
    if (file_exists(DB_PATH)) {
        unlink(DB_PATH);
    }
});
