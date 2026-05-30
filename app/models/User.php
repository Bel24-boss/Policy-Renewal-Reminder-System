<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class User extends Model {
    protected $table = 'users';

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ? AND status = 'Active'");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function updateLastLogin($id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET last_login = NOW() WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (full_name, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role'],
            $data['status'] ?? 'Active'
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET full_name = ?, email = ?, role = ?, status = ?";
        $params = [$data['full_name'], $data['email'], $data['role'], $data['status']];
        
        if (!empty($data['password'])) {
            $sql .= ", password = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
