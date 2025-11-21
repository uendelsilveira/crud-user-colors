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
				self::$instance = new Database();
			}
			return self::$instance->pdo;
		}
	}