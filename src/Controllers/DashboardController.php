<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 20/11/25
	*/
	
	namespace src\Controllers;
	
	use src\Models\User;
	use src\Models\Color;
	
	class DashboardController {
		private $userModel;
		private $colorModel;
		
		public function __construct() {
			$this->userModel = new User();
			$this->colorModel = new Color();
		}
		
		public function index() {
			$totalUsers = $this->userModel->count();
			$totalColors = $this->colorModel->count();
			
			// Calculate average colors per user (simple metric)
			$avgColors = $totalUsers > 0 ? round($totalColors / $totalUsers, 1) : 0;
			
			view('dashboard.php', [
				'totalUsers' => $totalUsers,
				'totalColors' => $totalColors,
				'avgColors' => $avgColors
			]);
		}
	}
