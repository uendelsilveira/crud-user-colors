<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 20/11/25
	*/
	
	namespace src\Models;
	
	class Color
	{
		private $db;
		public function __construct() {
			$this->db = Database::getInstance();
		}
		
		public function all() {
			$stmt = $this->db->query('
				SELECT c.*, COUNT(uc.user_id) as user_count
				FROM colors c
				LEFT JOIN user_colors uc ON c.id = uc.color_id
				GROUP BY c.id
				ORDER BY c.id ASC
			');
			return $stmt->fetchAll(\PDO::FETCH_ASSOC);
		}
		
		public function find($id) {
			$stmt = $this->db->prepare('SELECT * FROM colors WHERE id = :id LIMIT 1');
			$stmt->execute([':id' => $id]);
			return $stmt->fetch(\PDO::FETCH_ASSOC);
		}
		
		public function create($name) {
			$stmt = $this->db->prepare('INSERT INTO colors (name) VALUES (:name)');
			$stmt->execute([':name' => $name]);
			return $this->db->lastInsertId();
		}

		public function update($id, $name) {
			$stmt = $this->db->prepare('UPDATE colors SET name = :name WHERE id = :id');
			return $stmt->execute([':name' => $name, ':id' => $id]);
		}

		public function delete($id) {
			$stmt = $this->db->prepare('SELECT COUNT(*) FROM user_colors WHERE color_id = :id');
			$stmt->execute([':id' => $id]);
			if ($stmt->fetchColumn() > 0) {
				$_SESSION['error'] = 'Não é possível excluir uma cor associada a um usuário.';
				return false;
			}

			$stmt = $this->db->prepare('DELETE FROM colors WHERE id = :id');
			return $stmt->execute([':id' => $id]);
		}
	}