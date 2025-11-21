<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 20/11/25
	*/

	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
	
	session_start();
	
	require_once __DIR__ . '/../src/Config.php';
	require_once __DIR__ . '/../src/Models/Database.php';
	require_once __DIR__ . '/../src/Models/User.php';
	require_once __DIR__ . '/../src/Models/Color.php';
	require_once __DIR__ . '/../src/Models/Admin.php';
	require_once __DIR__ . '/../src/Controllers/UserControllers.php';
	require_once __DIR__ . '/../src/Controllers/ColorController.php';
	require_once __DIR__ . '/../src/Controllers/DashboardController.php';
	require_once __DIR__ . '/../src/Controllers/AuthController.php';
	require_once __DIR__ . '/../src/Controllers/ReportController.php';
	
	$action = $_GET['action'] ?? 'dashboard';
	
	// Public routes (no authentication required)
	$publicRoutes = ['login', 'authenticate'];
	
	// Check authentication for protected routes
	if (!in_array($action, $publicRoutes)) {
		src\Controllers\AuthController::requireAuth();
	}
	
	
	// Handle authentication routes first
	if ($action === 'login') {
		$controller = new src\Controllers\AuthController();
		$controller->login();
	} elseif ($action === 'authenticate') {
		$controller = new src\Controllers\AuthController();
		$controller->authenticate();
	} elseif ($action === 'logout') {
		$controller = new src\Controllers\AuthController();
		$controller->logout();
	} elseif ($action === 'reports') {
		$controller = new src\Controllers\ReportController();
		$controller->colorsByPeriod();
	} elseif (strpos($action, 'color') !== false && $action !== 'colors' && $action !== 'sync_colors') {
		$controller = new src\Controllers\ColorController();
		switch ($action) {
			case 'list_color':
				$controller->list();
				break;
			case 'create_color':
				$controller->create();
				break;
			case 'store_color':
				$controller->store();
				break;
			case 'edit_color':
				$controller->edit();
				break;
			case 'update_color':
				$controller->update();
				break;
			case 'delete_color':
				$controller->delete();
				break;
			default:
				header('Location: index.php?action=list_color');
				break;
		}
	} else {
		if ($action === 'dashboard') {
			$controller = new src\Controllers\DashboardController();
			$controller->index();
		} else {
			$controller = new src\Controllers\UserControllers();
			switch ($action) {
				case 'list_user':
					$controller->list();
					break;
				case 'create':
					$controller->create();
					break;
				case 'store':
					$controller->store();
					break;
				case 'edit':
					$controller->edit();
					break;
				case 'update':
					$controller->update();
					break;
				case 'delete':
					$controller->delete();
					break;
				case 'colors':
					$controller->colors();
					break;
				case 'sync_colors':
					$controller->syncColors();
					break;
				default:
					// Default to dashboard instead of user list
					$controller = new src\Controllers\DashboardController();
					$controller->index();
					break;
			}
		}
	}
	