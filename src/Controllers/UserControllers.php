<?php
	
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 20/11/25
	*/
	
	namespace src\Controllers;
	
	require_once __DIR__ . '/../Models/Database.php';
	require_once __DIR__ . '/../Models/User.php';
	require_once __DIR__ . '/../Models/Color.php';
	
	use src\Models\User;
	use src\Models\Color;
	
	class UserControllers
	{
		private User $userModel;
		private Color $colorModel;
		
		public function __construct() {
			$this->userModel = new User();
			$this->colorModel = new Color();
		}
		
		public function list() {
			$users = $this->userModel->all();
			view('users/list.php', ['users' => $users]);
		}
		
		public function create() {
			view('users/create.php');
		}
		
		public function store() {
			$name = trim($_POST['name'] ?? '');
			$email = trim($_POST['email'] ?? '');
			if ($name === '' || $email === '') {
				$_SESSION['error'] = 'Nome e email são obrigatórios';
				redirect('index.php?action=create');
			}
			$this->userModel->create(['name' => $name, 'email' => $email]);
			redirect('index.php');
		}
		
		public function edit() {
			$id = intval($_GET['id'] ?? 0);
			$user = $this->userModel->find($id);
			if (!$user) redirect('index.php');
			view('users/edit.php', ['user' => $user]);
		}
		
		public function update() {
			$id = intval($_POST['id'] ?? 0);
			$name = trim($_POST['name'] ?? '');
			$email = trim($_POST['email'] ?? '');
			if ($name === '' || $email === '') {
				$_SESSION['error'] = 'Nome e email são obrigatórios';
				redirect('index.php?action=edit&id=' . $id);
			}
			$this->userModel->update($id, ['name' => $name, 'email' => $email]);
			redirect('index.php');
		}
		
		public function delete() {
			$id = intval($_GET['id'] ?? 0);
			$this->userModel->delete($id);
			redirect('index.php');
		}
		
		public function colors() {
			$id = intval($_GET['id'] ?? 0);
			$user = $this->userModel->find($id);
			if (!$user) redirect('index.php');
			
			$colors = $this->colorModel->all();
			$userColorIds = $this->userModel->getColorIds($id);
			view('users/colors.php', ['user' => $user, 'colors' => $colors, 'userColorIds' => $userColorIds]);
		}
		
		public function syncColors() {
			$id = intval($_POST['user_id'] ?? 0);
			$colorIds = $_POST['colors'] ?? [];
			$colorIds = array_map('intval', $colorIds);
			$this->userModel->syncColors($id, $colorIds);
			redirect('index.php');
		}
	}