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
	
	class UserControllers
	{
		private User $userModel;
		private Color $colorModel;
		
		public function __construct()
		{
			$this->userModel = new User();
			$this->colorModel = new Color();
		}
		
		public function list()
		{
			$page = max(1, intval($_GET['page'] ?? 1));
			$perPage = 10;
			$users = $this->userModel->paginate($page, $perPage);
			$total = $this->userModel->count();
			$totalPages = ceil($total / $perPage);
			
			view('users/list.php', [
				'users' => $users,
				'currentPage' => $page,
				'totalPages' => $totalPages,
				'total' => $total
			]);
		}
		
		public function create()
		{
			view('users/create.php');
		}
		
		public function store()
		{
			$name = trim($_POST['name'] ?? '');
			$email = trim($_POST['email'] ?? '');
			if ($name === '' || $email === '') {
				$_SESSION['error'] = 'Name and email are required';
				redirect('/users/create');
			}
			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$_SESSION['error'] = 'Invalid email format';
				redirect('/users/create');
			}
			if (!$this->userModel->create(['name' => $name, 'email' => $email])) {
				$_SESSION['error'] = 'Email already exists';
				redirect('/users/create');
			}
			$_SESSION['success'] = 'User created successfully!';
			redirect('/users');
		}
		
		public function edit()
		{
			$id = intval($_GET['id'] ?? 0);
			$user = $this->userModel->find($id);
			if (!$user) {
				redirect('/users');
			}
			view('users/edit.php', ['user' => $user]);
		}
		
		public function update()
		{
			$id = intval($_POST['id'] ?? 0);
			$name = trim($_POST['name'] ?? '');
			$email = trim($_POST['email'] ?? '');
			if ($name === '' || $email === '') {
				$_SESSION['error'] = 'Name and email are required';
				redirect('/users/edit?id=' . $id);
			}
			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$_SESSION['error'] = 'Invalid email format';
				redirect('/users/edit?id=' . $id);
			}
			if (!$this->userModel->update($id, ['name' => $name, 'email' => $email])) {
				$_SESSION['error'] = 'Email already exists';
				redirect('/users/edit?id=' . $id);
			}
			$_SESSION['success'] = 'User updated successfully!';
			redirect('/users');
		}
		
		public function delete()
		{
			$id = intval($_GET['id'] ?? 0);
			$this->userModel->delete($id);
			$_SESSION['success'] = 'User deleted successfully!';
			redirect('/users');
		}
		
		public function colors()
		{
			$id = intval($_GET['id'] ?? 0);
			$user = $this->userModel->find($id);
			if (!$user) {
				redirect('/users');
			}
			
			$colors = $this->colorModel->all();
			$userColorIds = $this->userModel->getColorIds($id);
			view('users/colors.php', ['user' => $user, 'colors' => $colors, 'userColorIds' => $userColorIds]);
		}
		
		public function syncColors()
		{
			$id = intval($_POST['user_id'] ?? 0);
			$colorIds = $_POST['colors'] ?? [];
			$colorIds = array_map('intval', $colorIds);
			$this->userModel->syncColors($id, $colorIds);
			$_SESSION['success'] = 'Colors updated successfully!';
			redirect('/users');
		}
	}