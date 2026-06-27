<?php
namespace App\Models;

use App\Core\Model;

class Metric extends Model {
    protected string $table = 'metrics';

    public function record(int $deviceId, array $data): void {
        $this->db->execute(
            "INSERT INTO metrics (device_id, cpu_usage, ram_usage, disk_usage, network_in, network_out, packet_rate, temperature, uptime)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [$deviceId, $data['cpu'] ?? 0, $data['ram'] ?? 0, $data['disk'] ?? 0,
             $data['net_in'] ?? 0, $data['net_out'] ?? 0, $data['pkt'] ?? 0,
             $data['temp'] ?? null, $data['uptime'] ?? 0]
        );
    }

    public function getLatest(int $deviceId): ?array {
        return $this->db->fetchOne(
            "SELECT * FROM metrics WHERE device_id = ? ORDER BY recorded_at DESC LIMIT 1",
            [$deviceId]
        );
    }

    public function getHistory(int $deviceId, int $minutes = 30): array {
        return $this->db->fetchAll(
            "SELECT * FROM metrics WHERE device_id = ? AND recorded_at >= DATE_SUB(NOW(), INTERVAL ? MINUTE) ORDER BY recorded_at ASC",
            [$deviceId, $minutes]
        );
    }

    public function getAggregated(int $userId): array {
        return $this->db->fetchOne(
            "SELECT
                ROUND(AVG(m.cpu_usage), 1) as avg_cpu,
                ROUND(AVG(m.ram_usage), 1) as avg_ram,
                ROUND(AVG(m.disk_usage), 1) as avg_disk,
                SUM(m.network_in + m.network_out) as total_traffic,
                SUM(m.packet_rate) as total_packets
             FROM metrics m
             JOIN devices d ON d.id = m.device_id
             WHERE d.user_id = ?
               AND m.recorded_at = (SELECT MAX(m2.recorded_at) FROM metrics m2 WHERE m2.device_id = m.device_id)",
            [$userId]
        );
    }

    public function getTrafficSeries(int $userId, int $points = 20): array {
        return $this->db->fetchAll(
            "SELECT DATE_FORMAT(m.recorded_at,'%H:%i:%s') as time_label,
                    SUM(m.network_in) as net_in, SUM(m.network_out) as net_out, SUM(m.packet_rate) as packets
             FROM metrics m JOIN devices d ON d.id = m.device_id
             WHERE d.user_id = ?
             GROUP BY m.recorded_at ORDER BY m.recorded_at DESC LIMIT ?",
            [$userId, $points]
        );
    }
}
