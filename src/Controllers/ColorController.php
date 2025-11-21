<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created: 21/11/2025 03:28:16
	*/
	
	namespace src\Controllers;
	
	require_once __DIR__ . '/../Models/Color.php';
	
	use src\Models\Color;
	
	class ColorController
	{
		private $colorModel;
		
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
			$hexColor = trim($_POST['hex_color'] ?? '#4f46e5');
			
			if ($name === '') {
				$_SESSION['error'] = 'Color name is required';
				redirect('index.php?action=create_color');
			}
			
			$this->colorModel->create($name, $hexColor);
			$_SESSION['success'] = 'Color created successfully!';
			redirect('index.php?action=list_color');
		}
		
		public function edit()
		{
			$id = intval($_GET['id'] ?? 0);
			$color = $this->colorModel->find($id);
			if (!$color) {
				redirect('index.php?action=list_color');
			}
			view('colors/edit.php', ['color' => $color]);
		}
		
		public function update()
		{
			$id = intval($_POST['id'] ?? 0);
			$name = trim($_POST['name'] ?? '');
			$hexColor = trim($_POST['hex_color'] ?? '#4f46e5');
			
			if ($name === '') {
				$_SESSION['error'] = 'Color name is required';
				redirect('index.php?action=edit_color&id=' . $id);
			}
			
			$this->colorModel->update($id, $name, $hexColor);
			$_SESSION['success'] = 'Color updated successfully!';
			redirect('index.php?action=list_color');
		}
		
		public function delete()
		{
			$id = intval($_GET['id'] ?? 0);
			if ($this->colorModel->delete($id)) {
				$_SESSION['success'] = 'Color deleted successfully!';
			}
			redirect('index.php?action=list_color');
		}
	}