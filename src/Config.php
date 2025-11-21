<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 20/11/25
	*/
	
	define('DB_PATH', __DIR__ . '/../database/db.sqlite');


	if (!file_exists(DB_PATH)) {
		
		require __DIR__ . '/../database/setup.php';
	}
	
	function view($path, $data = []) {
		extract($data);
		require __DIR__ . '/Views/' . $path;
		require __DIR__ . '/Views/footer.php';
	}
	
	function redirect($url) {
		header('Location: ' . $url);
		exit;
	}