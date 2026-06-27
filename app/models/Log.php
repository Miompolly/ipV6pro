<?php
namespace App\Models;

use App\Core\Model;

class Log extends Model {
    protected string $table = 'logs';

    public function write(string $level, string $message, string $category = 'system', ?int $deviceId = null, ?int $userId = null, array $context = []): void {
        $this->db->execute(
            "INSERT INTO logs (device_id, user_id, level, category, message, context, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$deviceId, $userId, $level, $category, $message, $context ? json_encode($context) : null, $_SERVER['REMOTE_ADDR'] ?? null]
        );
    }

    public function getRecent(int $userId, int $limit = 100, string $level = ''): array {
        $sql = "SELECT l.*, d.name as device_name FROM logs l
                LEFT JOIN devices d ON d.id = l.device_id
                WHERE (l.user_id = ? OR d.user_id = ?)";
        $params = [$userId, $userId];
        if ($level) { $sql .= " AND l.level = ?"; $params[] = $level; }
        $sql .= " ORDER BY l.created_at DESC LIMIT ?";
        $params[] = $limit;
        return $this->db->fetchAll($sql, $params);
    }

    public function countByLevel(int $userId): array {
        return $this->db->fetchAll(
            "SELECT l.level, COUNT(*) as cnt FROM logs l
             LEFT JOIN devices d ON d.id = l.device_id
             WHERE l.user_id = ? OR d.user_id = ?
             GROUP BY l.level",
            [$userId, $userId]
        );
    }
}
