<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 21/11/25
	*/
	
	namespace src\Models;
	
	class Admin
	{
		private $db;
		
		public function __construct() {
			$this->db = Database::getInstance();
		}
		
		/**
		 * Authenticate admin user with email and password
		 * @param string $email
		 * @param string $password
		 * @return array|false Returns admin data if authenticated, false otherwise
		 */
		public function authenticate($email, $password) {
			$stmt = $this->db->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
			$stmt->execute([':email' => $email]);
			$admin = $stmt->fetch(\PDO::FETCH_ASSOC);
			
			if ($admin && password_verify($password, $admin['password_hash'])) {
				// Remove password hash from returned data
				unset($admin['password_hash']);
				return $admin;
			}
			
			return false;
		}
		
		/**
		 * Find admin by ID
		 * @param int $id
		 * @return array|false
		 */
		public function find($id) {
			$stmt = $this->db->prepare('SELECT id, username, email, created_at FROM admins WHERE id = :id LIMIT 1');
			$stmt->execute([':id' => $id]);
			return $stmt->fetch(\PDO::FETCH_ASSOC);
		}
		
		/**
		 * Find admin by email
		 * @param string $email
		 * @return array|false
		 */
		public function findByEmail($email) {
			$stmt = $this->db->prepare('SELECT id, username, email, created_at FROM admins WHERE email = :email LIMIT 1');
			$stmt->execute([':email' => $email]);
			return $stmt->fetch(\PDO::FETCH_ASSOC);
		}
		
		/**
		 * Create new admin
		 * @param array $data Must contain: username, email, password
		 * @return int Last inserted ID
		 */
		public function create($data) {
			$passwordHash = password_hash($data['password'], PASSWORD_BCRYPT);
			$stmt = $this->db->prepare('INSERT INTO admins (username, email, password_hash) VALUES (:username, :email, :password_hash)');
			$stmt->execute([
				':username' => $data['username'],
				':email' => $data['email'],
				':password_hash' => $passwordHash
			]);
			return $this->db->lastInsertId();
		}
		
		/**
		 * Get all admins
		 * @return array
		 */
		public function all() {
			$stmt = $this->db->query('SELECT id, username, email, created_at FROM admins ORDER BY id DESC');
			return $stmt->fetchAll(\PDO::FETCH_ASSOC);
		}
	}
