<?php

namespace App\Models;

use App\Core\Model;

class Document extends Model {
    protected $table = 'documents';

    public function getByPolicyId($policyId) {
        $stmt = $this->db->prepare("
            SELECT d.*, u.full_name as uploader 
            FROM {$this->table} d 
            LEFT JOIN users u ON d.uploaded_by = u.id 
            WHERE d.policy_id = ? 
            ORDER BY d.created_at DESC
        ");
        $stmt->execute([$policyId]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (policy_id, original_name, stored_name, file_type, uploaded_by) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['policy_id'],
            $data['original_name'],
            $data['stored_name'],
            $data['file_type'],
            $_SESSION['user_id']
        ]);
    }
}
