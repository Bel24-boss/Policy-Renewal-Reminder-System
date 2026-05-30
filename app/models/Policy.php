<?php

namespace App\Models;

use App\Core\Model;

class Policy extends Model {
    protected $table = 'policies';

    public function getStats() {
        $stats = [
            'total' => 0,
            'active' => 0,
            'expired' => 0,
            'pending' => 0
        ];

        $stmt = $this->db->query("SELECT status, COUNT(*) as count FROM {$this->table} GROUP BY status");
        $results = $stmt->fetchAll();

        foreach ($results as $row) {
            if ($row['status'] === 'Active') $stats['active'] = $row['count'];
            if ($row['status'] === 'Expired') $stats['expired'] = $row['count'];
            if ($row['status'] === 'Pending Renewal') $stats['pending'] = $row['count'];
            $stats['total'] += $row['count'];
        }

        return $stats;
    }

    public function getRecent($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT ?");
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getExpiringSoon($days = 30) {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE status != 'Expired' 
            AND renewal_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
            ORDER BY renewal_date ASC
        ");
        $stmt->bindValue(1, $days, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function search($query, $status = null) {
        $sql = "SELECT * FROM {$this->table} WHERE (policy_number LIKE ? OR client_name LIKE ?)";
        $params = ["%$query%", "%$query%"];

        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY renewal_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} 
            (policy_number, client_name, insurance_type, premium_amount, start_date, renewal_date, status, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['policy_number'],
            $data['client_name'],
            $data['insurance_type'],
            $data['premium_amount'],
            $data['start_date'],
            $data['renewal_date'],
            $data['status'],
            $_SESSION['user_id']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} SET 
            policy_number = ?, client_name = ?, insurance_type = ?, 
            premium_amount = ?, start_date = ?, renewal_date = ?, status = ? 
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['policy_number'],
            $data['client_name'],
            $data['insurance_type'],
            $data['premium_amount'],
            $data['start_date'],
            $data['renewal_date'],
            $data['status'],
            $id
        ]);
    }

    public function getMonthlyRenewals() {
        $stmt = $this->db->query("
            SELECT 
                DATE_FORMAT(renewal_date, '%b') as month,
                COUNT(*) as count
            FROM {$this->table}
            WHERE renewal_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(renewal_date, '%m'), month
            ORDER BY DATE_FORMAT(renewal_date, '%m') ASC
        ");
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
