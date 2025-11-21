<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 21/11/25
	*/
	
	namespace src\Controllers;
	
	use src\Models\Admin;
	
	class AuthController
	{
		private Admin $adminModel;
		
		public function __construct() {
			$this->adminModel = new Admin();
		}
		
		/**
		 * Show login form
		 */
		public function login(): void
		{
			view('login.php');
		}
		
		/**
		 * Process login authentication
		 */
		public function authenticate(): void
		{
			if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
				redirect('index.php?action=login');
				return;
			}
			
			$email = trim($_POST['email'] ?? '');
			$password = $_POST['password'] ?? '';
			
			if (empty($email) || empty($password)) {
				$_SESSION['error'] = 'Please fill in all fields.';
				redirect('index.php?action=login');
				return;
			}
			
			$admin = $this->adminModel->authenticate($email, $password);
			
			if ($admin) {
				$_SESSION['admin_id'] = $admin['id'];
				$_SESSION['admin_username'] = $admin['username'];
				$_SESSION['admin_email'] = $admin['email'];
				$_SESSION['success'] = 'Logged in successfully!';
				redirect('index.php?action=dashboard');
			} else {
				$_SESSION['error'] = 'Invalid email or password.';
				redirect('index.php?action=login');
			}
		}
		
		/**
		 * Logout user
		 */
		public function logout(): void
		{
			unset($_SESSION['admin_id']);
			unset($_SESSION['admin_username']);
			unset($_SESSION['admin_email']);
			
			$_SESSION['success'] = 'Logged out successfully.';
			redirect('index.php?action=login');
		}
		
		/**
		 * Check if user is authenticated
		 * @return bool
		 */
		public static function isAuthenticated(): bool
		{
			return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
		}
		
		/**
		 * Require authentication (middleware)
		 * Redirects to login if not authenticated
		 */
		public static function requireAuth(): void
		{
			if (!self::isAuthenticated()) {
				redirect('index.php?action=login');
				exit;
			}
		}
	}
