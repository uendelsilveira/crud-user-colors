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
				SELECT c.*, c.hex_color, COUNT(uc.user_id) as user_count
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
		
		public function create($name, $hexColor = '#4f46e5') {
		$stmt = $this->db->prepare('INSERT INTO colors (name, hex_color) VALUES (:name, :hex_color)');
		$stmt->execute([':name' => $name, ':hex_color' => $hexColor]);
		return $this->db->lastInsertId();
	}

		public function update($id, $name, $hexColor) {
		$stmt = $this->db->prepare('UPDATE colors SET name = :name, hex_color = :hex_color WHERE id = :id');
		return $stmt->execute([':name' => $name, ':hex_color' => $hexColor, ':id' => $id]);
	}

		public function delete($id) {
			$stmt = $this->db->prepare('SELECT COUNT(*) FROM user_colors WHERE color_id = :id');
			$stmt->execute([':id' => $id]);
			if ($stmt->fetchColumn() > 0) {
				$_SESSION['error'] = 'Cannot delete a color associated with a user.';
				return false;
			}

			$stmt = $this->db->prepare('DELETE FROM colors WHERE id = :id');
			return $stmt->execute([':id' => $id]);
		}
	
	public function paginate($page = 1, $perPage = 10) {
		$offset = ($page - 1) * $perPage;
		$stmt = $this->db->prepare('
			SELECT c.*, COUNT(uc.user_id) as user_count
			FROM colors c
			LEFT JOIN user_colors uc ON c.id = uc.color_id
			GROUP BY c.id
			ORDER BY c.id ASC
			LIMIT :limit OFFSET :offset
		');
		$stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
		$stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
		$stmt->execute();
		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}
	
	public function count() {
		$stmt = $this->db->query('SELECT COUNT(*) as total FROM colors');
		return $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
	}
}