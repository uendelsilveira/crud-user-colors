<?php
	
	use src\Controllers\AuthController;
	use src\Controllers\ColorController;
	use src\Controllers\DashboardController;
	use src\Controllers\ReportController;
	use src\Controllers\UserControllers;
	
	return [
		// Auth
		['GET', '/login', [AuthController::class, 'login']],
		['POST', '/login', [AuthController::class, 'authenticate']],
		['GET', '/logout', [AuthController::class, 'logout']],
		
		// Dashboard
		['GET', '/', [DashboardController::class, 'index']],
		
		// Users
		['GET', '/users', [UserControllers::class, 'list']],
		['GET', '/users/create', [UserControllers::class, 'create']],
		['POST', '/users', [UserControllers::class, 'store']],
		['GET', '/users/edit', [UserControllers::class, 'edit']],
		['POST', '/users/update', [UserControllers::class, 'update']],
		['GET', '/users/delete', [UserControllers::class, 'delete']],
		['GET', '/users/colors', [UserControllers::class, 'colors']],
		['POST', '/users/colors', [UserControllers::class, 'syncColors']],
		
		// Colors
		['GET', '/colors', [ColorController::class, 'list']],
		['GET', '/colors/create', [ColorController::class, 'create']],
		['POST', '/colors', [ColorController::class, 'store']],
		['GET', '/colors/edit', [ColorController::class, 'edit']],
		['POST', '/colors/update', [ColorController::class, 'update']],
		['GET', '/colors/delete', [ColorController::class, 'delete']],
		
		// Reports
		['GET', '/reports/colors-by-period', [ReportController::class, 'colorsByPeriod']],
		['GET', '/reports/colors-by-period/{startDate}/{endDate}', [ReportController::class, 'colorsByPeriod']],
	];