<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Config.php';

use src\Core\Router;
use src\Controllers\AuthController;

$router = new Router();
$routes = require __DIR__ . '/../routes.php';

foreach ($routes as $route) {
    $router->add($route[0], $route[1], $route[2]);
}

// Authentication Middleware
$publicRoutes = ['/login', '/'];
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (!in_array($requestPath, $publicRoutes) && strpos($requestPath, '/login') === false) {
    AuthController::requireAuth();
}

$router->dispatch();