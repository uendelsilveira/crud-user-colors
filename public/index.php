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
	
	require_once __DIR__ . '/../src/Config.php';
	require_once __DIR__ . '/../src/Models/Database.php';
	require_once __DIR__ . '/../src/Models/User.php';
	require_once __DIR__ . '/../src/Models/Color.php';
	require_once __DIR__ . '/../src/Controllers/UserControllers.php';
	require_once __DIR__ . '/../src/Controllers/ColorController.php';
	
	$action = $_GET['action'] ?? 'list';
	
	if (strpos($action, 'color') !== false) {
		$controller = new src\Controllers\ColorController();
		switch ($action) {
			case 'list_colors':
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
				header('Location: index.php?action=list_colors');
				break;
		}
	} else {
		$controller = new src\Controllers\UserControllers();
		switch ($action) {
			case 'list':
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
				header('Location: index.php');
				break;
		}
	}
	