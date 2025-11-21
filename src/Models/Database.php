<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 20/11/25
	*/
	namespace src\Models;
	
	class Database {
		private static $instance = null;
		private $pdo;
		
		private function __construct() {
			$path = \DB_PATH;
			if (!file_exists(dirname($path))) {
				mkdir(dirname($path), 0755, true);
			}
			$this->pdo = new \PDO('sqlite:' . $path);
			$this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
		}
		
		public static function getInstance() {
		if (self::$instance === null) {
			// Don't run setup.php if we're in test mode or if DB_PATH is already defined
			$dbPath = defined('DB_PATH') ? DB_PATH : __DIR__ . '/../../database/db.sqlite';
			
			// Only check and run setup if not in test environment
			if (!defined('PHPUNIT_TEST') && !file_exists($dbPath) && $dbPath !== ':memory:') {
				require __DIR__ . '/../../database/setup.php';
			}
			
			self::$instance = new \PDO('sqlite:' . $dbPath);
			self::$instance->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
		}
		return self::$instance;
		}
	}