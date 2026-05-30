<?php

namespace App\Models;

use App\Core\Model;

class ActivityLog extends Model {
    protected $table = 'activity_logs';

    public function log($userId, $action, $description) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$userId, $action, $description, $ip]);
    }

    public function getRecent($limit = 10) {
        $stmt = $this->db->prepare("
            SELECT al.*, u.full_name 
            FROM {$this->table} al 
            LEFT JOIN users u ON al.user_id = u.id 
            ORDER BY al.created_at DESC 
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
