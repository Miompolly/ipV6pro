<?php
namespace App\Models;

use App\Core\Model;

class Command extends Model {
    protected string $table = 'commands';

    public function create(int $userId, ?int $deviceId, string $cmd, ?string $name = null): int {
        $this->db->execute(
            "INSERT INTO commands (user_id, device_id, name, command, status) VALUES (?, ?, ?, ?, 'pending')",
            [$userId, $deviceId, $name, $cmd]
        );
        return (int)$this->db->lastInsertId();
    }

    public function updateResult(int $id, string $output, string $status, int $exitCode, float $execTime): void {
        $this->db->execute(
            "UPDATE commands SET output=?, status=?, exit_code=?, execution_time=?, executed_at=NOW() WHERE id=?",
            [$output, $status, $exitCode, $execTime, $id]
        );
    }

    public function getByUser(int $userId, int $limit = 50): array {
        return $this->db->fetchAll(
            "SELECT c.*, d.name as device_name FROM commands c
             LEFT JOIN devices d ON d.id = c.device_id
             WHERE c.user_id = ? ORDER BY c.created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public function getSaved(int $userId): array {
        return $this->db->fetchAll(
            "SELECT * FROM commands WHERE user_id = ? AND name IS NOT NULL ORDER BY name",
            [$userId]
        );
    }
}
