<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 21/11/25
	*/
	
	namespace src\Controllers;
	
	use src\Models\User;
	use src\Models\Color;
	
	class ReportController
	{
		private User $userModel;
		private Color $colorModel;
		
		public function __construct()
		{
			$this->userModel = new User();
			$this->colorModel = new Color();
		}
		
		/**
		 * Display colors linked by period report
		 *
		 * @param string|null $startDate
		 * @param string|null $endDate
		 */
		public function colorsByPeriod(?string $startDate = null, ?string $endDate = null)
		{
			$results = [];
			$stats = [];
			
			$userId = $_GET['user_id'] ?? null;
			$colorId = $_GET['color_id'] ?? null;
			
			if ($startDate && $endDate) {
				$results = $this->userModel->getColorsByPeriod($startDate, $endDate, $userId, $colorId);
				
				$stats = [
					'total_links' => count($results),
					'unique_users' => count(array_unique(array_column($results, 'user_id'))),
					'unique_colors' => count(array_unique(array_column($results, 'color_id')))
				];
			}
			
			$users = $this->userModel->all();
			$colors = $this->colorModel->all();
			
			view('reports/colors_by_period.php', [
				'results' => $results,
				'stats' => $stats,
				'users' => $users,
				'colors' => $colors,
				'filters' => [
					'start_date' => $startDate ?? '',
					'end_date' => $endDate ?? '',
					'user_id' => $userId,
					'color_id' => $colorId
				]
			]);
		}
	}
