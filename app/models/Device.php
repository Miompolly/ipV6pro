<?php
namespace App\Models;

use App\Core\Model;

class Device extends Model {
    protected string $table = 'devices';

    public function create(array $d): int {
        $this->db->execute(
            "INSERT INTO devices (user_id, name, type, ip_address, ipv6_address, mac_address, location, os_version, api_key)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [$d['user_id'], $d['name'], $d['type'], $d['ip_address'], $d['ipv6_address'] ?? null,
             $d['mac_address'] ?? null, $d['location'] ?? null, $d['os_version'] ?? null,
             bin2hex(random_bytes(16))]
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): bool {
        return $this->db->execute(
            "UPDATE devices SET name=?, type=?, ip_address=?, ipv6_address=?, mac_address=?, location=?, os_version=?, status=? WHERE id=?",
            [$d['name'], $d['type'], $d['ip_address'], $d['ipv6_address'] ?? null,
             $d['mac_address'] ?? null, $d['location'] ?? null, $d['os_version'] ?? null,
             $d['status'] ?? 'offline', $id]
        );
    }

    public function getByUser(int $userId): array {
        return $this->db->fetchAll(
            "SELECT d.*, m.cpu_usage, m.ram_usage, m.network_in, m.network_out, m.packet_rate, m.recorded_at
             FROM devices d
             LEFT JOIN metrics m ON m.id = (SELECT id FROM metrics WHERE device_id = d.id ORDER BY recorded_at DESC LIMIT 1)
             WHERE d.user_id = ? ORDER BY d.name",
            [$userId]
        );
    }

    public function getStats(int $userId): array {
        return $this->db->fetchOne(
            "SELECT
                COUNT(*) as total,
                SUM(status='online') as online,
                SUM(status='offline') as offline,
                SUM(status='warning') as warning,
                SUM(status='error') as error_count
             FROM devices WHERE user_id = ?",
            [$userId]
        );
    }

    public function findByIpv6(string $ipv6): ?array {
        return $this->db->fetchOne(
            "SELECT * FROM devices WHERE ipv6_address = ? LIMIT 1",
            [$ipv6]
        );
    }

    public function updateStatus(int $id, string $status): void {
        $this->db->execute("UPDATE devices SET status=?, last_seen=NOW() WHERE id=?", [$status, $id]);
    }
}
