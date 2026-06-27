<?php
namespace App\Models;

use App\Core\Model;

class Alert extends Model {
    protected string $table = 'alerts';

    public function getForUser(int $userId, bool $unreadOnly = false): array {
        $sql = "SELECT a.*, d.name as device_name FROM alerts a
                LEFT JOIN devices d ON d.id = a.device_id
                WHERE (a.user_id = ? OR d.user_id = ?)";
        $params = [$userId, $userId];
        if ($unreadOnly) $sql .= " AND a.is_read = 0";
        $sql .= " ORDER BY a.created_at DESC LIMIT 50";
        return $this->db->fetchAll($sql, $params);
    }

    public function countUnread(int $userId): int {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) as cnt FROM alerts a LEFT JOIN devices d ON d.id = a.device_id
             WHERE (a.user_id = ? OR d.user_id = ?) AND a.is_read = 0",
            [$userId, $userId]
        );
        return (int)($row['cnt'] ?? 0);
    }

    public function markRead(int $id): void {
        $this->db->execute("UPDATE alerts SET is_read = 1 WHERE id = ?", [$id]);
    }

    public function markAllRead(int $userId): void {
        $this->db->execute(
            "UPDATE alerts a LEFT JOIN devices d ON d.id = a.device_id
             SET a.is_read = 1 WHERE a.user_id = ? OR d.user_id = ?",
            [$userId, $userId]
        );
    }

    public function create(array $data): void {
        $this->db->execute(
            "INSERT INTO alerts (device_id, user_id, type, severity, title, message, threshold_value, actual_value) VALUES (?,?,?,?,?,?,?,?)",
            [$data['device_id'] ?? null, $data['user_id'] ?? null, $data['type'], $data['severity'],
             $data['title'], $data['message'], $data['threshold'] ?? null, $data['actual'] ?? null]
        );
    }
}
