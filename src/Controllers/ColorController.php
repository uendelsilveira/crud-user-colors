<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created: 21/11/2025 03:28:16
	*/
	
	namespace src\Controllers;
	
	use src\Models\Color;
	
	class ColorController
	{
		private Color $colorModel;
		
		public function __construct()
		{
			$this->colorModel = new Color();
		}
		
		public function list()
		{
			$page = max(1, intval($_GET['page'] ?? 1));
			$perPage = 10;
			$colors = $this->colorModel->paginate($page, $perPage);
			$total = $this->colorModel->count();
			$totalPages = ceil($total / $perPage);
			
			view('colors/list.php', [
				'colors' => $colors,
				'currentPage' => $page,
				'totalPages' => $totalPages,
				'total' => $total
			]);
		}
		
		public function create()
		{
			view('colors/create.php');
		}
		
		public function store()
		{
			$name = trim($_POST['name'] ?? '');
			$hexColor = trim($_POST['hex_color'] ?? '');
			
			if ($name === '' || $hexColor === '') {
				$_SESSION['error'] = 'Color name and hex code are required';
				redirect('/colors/create');
			}
			
			if (!preg_match('/^#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/', $hexColor)) {
				$_SESSION['error'] = 'Invalid hex color format. Use #RRGGBB or #RGB.';
				redirect('/colors/create');
			}
			
			$this->colorModel->create($name, $hexColor);
			$_SESSION['success'] = 'Color created successfully!';
			redirect('/colors');
		}
		
		public function edit()
		{
			$id = intval($_GET['id'] ?? 0);
			$color = $this->colorModel->find($id);
			if (!$color) {
				redirect('/colors');
			}
			view('colors/edit.php', ['color' => $color]);
		}
		
		public function update()
		{
			$id = intval($_POST['id'] ?? 0);
			$name = trim($_POST['name'] ?? '');
			$hexColor = trim($_POST['hex_color'] ?? '');
			
			if ($name === '' || $hexColor === '') {
				$_SESSION['error'] = 'Color name and hex code are required';
				redirect('/colors/edit?id=' . $id);
			}
			
			if (!preg_match('/^#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/', $hexColor)) {
				$_SESSION['error'] = 'Invalid hex color format. Use #RRGGBB or #RGB.';
				redirect('/colors/edit?id=' . $id);
			}
			
			$this->colorModel->update($id, $name, $hexColor);
			$_SESSION['success'] = 'Color updated successfully!';
			redirect('/colors');
		}
		
		public function delete()
		{
			$id = intval($_GET['id'] ?? 0);
			if ($this->colorModel->delete($id)) {
				$_SESSION['success'] = 'Color deleted successfully!';
			}
			redirect('/colors');
		}
	}