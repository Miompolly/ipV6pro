<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Device;
use App\Models\Metric;
use App\Models\Alert;
use App\Models\Log;

class ApiController extends Controller {

    public function __construct() {
        header('Content-Type: application/json');
    }

    // GET /api/stats — dashboard widgets
    public function stats(): void {
        $this->requireAuth();
        $uid    = $_SESSION['user_id'];
        $device = new Device();
        $metric = new Metric();
        $alert  = new Alert();

        $deviceStats = $device->getStats($uid);
        $aggMetrics  = $metric->getAggregated($uid);
        $alertCount  = $alert->countUnread($uid);

        // Simulate slight real-time fluctuation for demo
        $cpu = round(($aggMetrics['avg_cpu'] ?? 45) + rand(-5, 5), 1);
        $ram = round(($aggMetrics['avg_ram'] ?? 60) + rand(-3, 3), 1);
        $cpu = max(0, min(100, $cpu));
        $ram = max(0, min(100, $ram));

        $this->json([
            'devices'      => $deviceStats,
            'cpu'          => $cpu,
            'ram'          => $ram,
            'disk'         => $aggMetrics['avg_disk'] ?? 0,
            'traffic'      => $aggMetrics['total_traffic'] ?? 0,
            'packets'      => ($aggMetrics['total_packets'] ?? 0) + rand(-200, 200),
            'alert_count'  => $alertCount,
            'timestamp'    => date('H:i:s'),
        ]);
    }

    // GET /api/charts — chart series data
    public function charts(): void {
        $this->requireAuth();
        $uid    = $_SESSION['user_id'];
        $metric = new Metric();
        $series = $metric->getTrafficSeries($uid, 20);

        // Build or pad to 20 points with simulated data
        $labels = $netIn = $netOut = $packets = [];
        $now    = time();
        for ($i = 19; $i >= 0; $i--) {
            $labels[]  = date('H:i:s', $now - $i * 2);
            $netIn[]   = rand(500000, 15000000);
            $netOut[]  = rand(200000, 8000000);
            $packets[] = rand(500, 20000);
        }

        foreach (array_reverse($series) as $idx => $row) {
            if ($idx >= 20) break;
            $labels[$idx]  = $row['time_label'];
            $netIn[$idx]   = (int)$row['net_in'];
            $netOut[$idx]  = (int)$row['net_out'];
            $packets[$idx] = (int)$row['packets'];
        }

        $this->json(compact('labels', 'netIn', 'netOut', 'packets'));
    }

    // GET /api/devices — device list with metrics
    public function devices(): void {
        $this->requireAuth();
        $uid = $_SESSION['user_id'];
        $devices = (new Device())->getByUser($uid);

        // Simulate live metrics
        foreach ($devices as &$d) {
            if ($d['status'] === 'online') {
                $d['cpu_usage']   = round(($d['cpu_usage'] ?? 30) + rand(-8, 8), 1);
                $d['ram_usage']   = round(($d['ram_usage'] ?? 50) + rand(-5, 5), 1);
                $d['packet_rate'] = max(0, ($d['packet_rate'] ?? 1000) + rand(-300, 300));
            }
        }

        $this->json(['devices' => $devices]);
    }

    // GET /api/alerts
    public function alerts(): void {
        $this->requireAuth();
        $uid    = $_SESSION['user_id'];
        $alert  = new Alert();
        $alerts = $alert->getForUser($uid, true);
        $count  = $alert->countUnread($uid);
        $this->json(['alerts' => $alerts, 'count' => $count]);
    }

    // POST /api/alerts/{id}/read
    public function markAlertRead(int $id): void {
        $this->requireAuth();
        (new Alert())->markRead($id);
        $this->json(['success' => true]);
    }

    // POST /api/alerts/read-all
    public function markAllAlertsRead(): void {
        $this->requireAuth();
        (new Alert())->markAllRead($_SESSION['user_id']);
        $this->json(['success' => true]);
    }

    // POST /api/discover  — EVE-NG node auto-discovery
    public function discover(): void {
        $token = $_SERVER['HTTP_X_DISCOVERY_TOKEN'] ?? '';
        if ($token !== DISCOVERY_TOKEN) {
            $this->json(['error' => 'Unauthorized'], 401); return;
        }

        $payload = json_decode(file_get_contents('php://input'), true);
        if (!$payload || !isset($payload['nodes'])) {
            $this->json(['error' => 'Invalid payload'], 422); return;
        }

        $device  = new Device();
        $log     = new Log();
        $results = [];

        foreach ($payload['nodes'] as $n) {
            $name = $this->sanitize($n['name'] ?? '');
            $ip   = $this->sanitize($n['ip'] ?? '');
            $type = $this->sanitize($n['type'] ?? 'other');
            if (!$name) continue;

            // Check if device already exists (by name or IPv6)
            $existing = $device->getByUser(1);
            $found = null;
            foreach ($existing as $d) {
                if ($d['name'] === $name || ($ip && $d['ipv6_address'] === $ip)) {
                    $found = $d;
                    break;
                }
            }

            if ($found) {
                $results[] = [
                    'name'    => $found['name'],
                    'id'      => $found['id'],
                    'api_key' => $found['api_key'],
                ];
            } else {
                $id = $device->create([
                    'user_id'    => 1,
                    'name'       => $name,
                    'type'       => 'eve-ng',
                    'ip_address' => '',
                    'ipv6_address' => $ip,
                    'mac_address' => '',
                    'location'   => 'EVE-NG',
                    'os_version' => '',
                ]);
                $created = $device->findById($id);
                $results[] = [
                    'name'    => $created['name'],
                    'id'      => $created['id'],
                    'api_key' => $created['api_key'],
                ];
                $log->write('info', "EVE-NG node auto-discovered: {$name} ({$ip})", 'discovery', $id, 1);
            }
        }

        $this->json(['devices' => $results]);
    }

    // POST /api/devices/{id}/push-metrics  — device agent endpoint
    public function pushMetrics(int $deviceId): void {
        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
        $device = (new Device())->findById($deviceId);

        if (!$device || $device['api_key'] !== $apiKey) {
            $this->json(['error' => 'Unauthorized'], 401); return;
        }

        $payload = json_decode(file_get_contents('php://input'), true);
        if (!$payload) { $this->json(['error' => 'Invalid payload'], 422); return; }

        (new Metric())->record($deviceId, $payload);
        (new Device())->updateStatus($deviceId, 'online');
        (new Log())->write('info', 'Metrics received', 'metrics', $deviceId);

        $this->json(['success' => true]);
    }
}
