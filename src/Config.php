<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 20/11/25
	*/
	
	define('DB_PATH', __DIR__ . '/../database/db.sqlite');

	// Note: Database setup should be run manually via: php database/setup.php
	// Or will be created automatically on first access if file doesn't exist
	
	
	function view($path, $data = []) {
		extract($data);
		require __DIR__ . '/Views/' . $path;
		require __DIR__ . '/Views/footer.php';
	}

	function viewAuth($path, $data = []) {
		extract($data);
		require __DIR__ . '/Views/' . $path;
	}
	
	function redirect($url) {
		header('Location: ' . $url);
		exit;
	}