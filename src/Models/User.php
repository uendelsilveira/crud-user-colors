<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created at: 20/11/25
	*/
	
	namespace src\Models;
	class User {
		private $db;
		public function __construct() {
			$this->db = Database::getInstance();
		}
		
		public function all() {
			$stmt = $this->db->query('
				SELECT u.*, COUNT(uc.color_id) as color_count
				FROM users u
				LEFT JOIN user_colors uc ON u.id = uc.user_id
				GROUP BY u.id
				ORDER BY u.id DESC
			');
			return $stmt->fetchAll(\PDO::FETCH_ASSOC);
		}
		
		public function find($id) {
			$stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
			$stmt->execute([':id' => $id]);
			return $stmt->fetch(\PDO::FETCH_ASSOC);
		}

		public function findByEmail($email) {
			$stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
			$stmt->execute([':email' => $email]);
			return $stmt->fetch(\PDO::FETCH_ASSOC);
		}
		
		public function create($data) {
			if ($this->findByEmail($data['email'])) {
				return false;
			}
			$stmt = $this->db->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');
			$stmt->execute([':name' => $data['name'], ':email' => $data['email']]);
			return $this->db->lastInsertId();
		}
		
		public function update($id, $data) {
			$user = $this->findByEmail($data['email']);
			if ($user && $user['id'] != $id) {
				return false;
			}
			$stmt = $this->db->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
			return $stmt->execute([':name' => $data['name'], ':email' => $data['email'], ':id' => $id]);
		}
		
		public function delete($id) {
			$stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
			$stmt->execute([':id' => $id]);
			$stmt = $this->db->prepare('DELETE FROM user_colors WHERE user_id = :id');
			$stmt->execute([':id' => $id]);
			return true;
		}
		
		public function getColorIds($userId) {
			$stmt = $this->db->prepare('SELECT color_id FROM user_colors WHERE user_id = :user_id');
			$stmt->execute([':user_id' => $userId]);
			return array_map(function($r){ return $r['color_id']; }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
		}
		
		public function syncColors($userId, $colorIds = []) {
			$this->db->beginTransaction();
			$stmt = $this->db->prepare('DELETE FROM user_colors WHERE user_id = :user_id');
			$stmt->execute([':user_id' => $userId]);
			
			$stmt = $this->db->prepare('INSERT INTO user_colors (user_id, color_id) VALUES (:user_id, :color_id)');
			foreach ($colorIds as $cid) {
				$stmt->execute([':user_id' => $userId, ':color_id' => $cid]);
			}
			$this->db->commit();
		}
	
	public function paginate($page = 1, $perPage = 10) {
		$offset = ($page - 1) * $perPage;
		$stmt = $this->db->prepare('
			SELECT u.*, COUNT(uc.color_id) as color_count
			FROM users u
			LEFT JOIN user_colors uc ON u.id = uc.user_id
			GROUP BY u.id
			ORDER BY u.id DESC
			LIMIT :limit OFFSET :offset
		');
		$stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
		$stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
		$stmt->execute();
		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}
	
	public function getColorsByPeriod($startDate, $endDate, $userId = null, $colorId = null) {
		$sql = '
			SELECT 
				u.id as user_id,
				u.name as user_name,
				u.email as user_email,
				c.id as color_id,
				c.name as color_name,
				c.hex_color,
				uc.created_at
			FROM user_colors uc
			INNER JOIN users u ON uc.user_id = u.id
			INNER JOIN colors c ON uc.color_id = c.id
			WHERE DATE(uc.created_at) >= :start_date 
			AND DATE(uc.created_at) <= :end_date
		';
		
		$params = [
			':start_date' => $startDate,
			':end_date' => $endDate
		];
		
		if ($userId) {
			$sql .= ' AND u.id = :user_id';
			$params[':user_id'] = $userId;
		}
		
		if ($colorId) {
			$sql .= ' AND c.id = :color_id';
			$params[':color_id'] = $colorId;
		}
		
		$sql .= ' ORDER BY uc.created_at DESC';
		
		$stmt = $this->db->prepare($sql);
		$stmt->execute($params);
		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}
	
	public function count() {
		$stmt = $this->db->query('SELECT COUNT(*) as total FROM users');
		return $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
	}
}