<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Command;
use App\Models\Log;
use App\Models\Device;
use App\Models\Metric;
use App\Models\Alert;

class CommandController extends Controller {
    private Command $command;
    private Log $log;

    public function __construct() {
        $this->command = new Command();
        $this->log     = new Log();
    }

    public function index(): void {
        $this->requireAuth();
        $uid      = $_SESSION['user_id'];
        $commands = $this->command->getByUser($uid);
        $saved    = $this->command->getSaved($uid);
        $devices  = (new Device())->getByUser($uid);
        $alert    = new Alert();
        $alertCount = $alert->countUnread($uid);
        $csrf     = $this->csrfToken();
        $this->view('dashboard.index', compact('commands', 'saved', 'devices', 'alertCount', 'csrf'));
    }

    public function execute(): void {
        $this->requireAuth();
        $this->verifyCsrf();
        $uid      = $_SESSION['user_id'];
        $cmd      = trim($_POST['command'] ?? '');
        $deviceId = (int)($_POST['device_id'] ?? 0) ?: null;
        $saveName = $this->sanitize($_POST['save_name'] ?? '');

        if (empty($cmd)) { $this->json(['error' => 'Command cannot be empty'], 422); return; }

        // Blacklist dangerous commands
        $blacklist = ['rm -rf', 'format', 'del /f', 'DROP TABLE', 'DROP DATABASE', 'shutdown', 'reboot'];
        foreach ($blacklist as $bad) {
            if (stripos($cmd, $bad) !== false) {
                $this->log->write('security', "Blocked command: {$cmd}", 'security', $deviceId, $uid);
                $this->json(['error' => 'Command not allowed for security reasons'], 403);
                return;
            }
        }

        $cmdId = $this->command->create($uid, $deviceId, $cmd, $saveName ?: null);

        $start = microtime(true);
        // Simulate execution — in production connect to device via SSH/API
        $output = $this->simulateExecution($cmd);
        $execTime = round(microtime(true) - $start, 3);
        $exitCode = str_contains($output, 'Error') ? 1 : 0;
        $status   = $exitCode === 0 ? 'completed' : 'failed';

        $this->command->updateResult($cmdId, $output, $status, $exitCode, $execTime);
        $this->log->write('info', "Command executed: {$cmd}", 'command', $deviceId, $uid);

        $this->json(compact('output', 'status', 'exitCode', 'execTime', 'cmdId'));
    }

    private function simulateExecution(string $cmd): string {
        $cmd = strtolower(trim($cmd));
        if (str_starts_with($cmd, 'ping')) {
            $ip = preg_replace('/[^a-fA-F0-9:]/', '', explode(' ', $cmd)[1] ?? '2001:db8::1');

            $deviceModel = new Device();
            $device = $deviceModel->findByIpv6($ip);
            if ($device) {
                $deviceModel->updateStatus($device['id'], 'online');
                (new Metric())->record($device['id'], [
                    'cpu'     => rand(15, 45),
                    'ram'     => rand(30, 65),
                    'disk'    => rand(20, 50),
                    'net_in'  => rand(100000, 5000000),
                    'net_out' => rand(50000, 2000000),
                    'pkt'     => rand(500, 8000),
                    'uptime'  => time() % 86400,
                ]);
                $this->log->write('info', "Ping response received from {$device['name']} ({$ip})", 'network', $device['id']);
            }

            return "PING {$ip}: 56 data bytes\n64 bytes from {$ip}: icmp_seq=0 ttl=55 time=12.4ms\n64 bytes from {$ip}: icmp_seq=1 ttl=55 time=11.8ms\n64 bytes from {$ip}: icmp_seq=2 ttl=55 time=13.1ms\n\n--- {$ip} ping statistics ---\n3 packets transmitted, 3 received, 0% packet loss\nround-trip min/avg/max = 11.8/12.4/13.1 ms";
        }
        if (str_contains($cmd, 'show ip route') || str_contains($cmd, 'ip route')) {
            return "Codes: C - connected, S - static, R - RIP, B - BGP\n\nB 0.0.0.0/0 [20/0] via 10.0.0.1, 2d03h\nC 10.0.0.0/30 is directly connected, GigabitEthernet0/0\nC 192.168.1.0/24 is directly connected, GigabitEthernet0/1\nS 172.16.0.0/16 [1/0] via 192.168.1.254\nB 203.0.113.0/24 [20/100] via 10.0.0.1, 1d12h";
        }
        if (str_contains($cmd, 'show interface') || str_contains($cmd, 'ifconfig') || str_contains($cmd, 'ip a')) {
            return "GigabitEthernet0/0 is up, line protocol is up\n  Hardware is iGbE, address is aa:bb:cc:dd:ee:ff\n  Internet address is 192.168.1.1/24\n  IPv6 address: 2001:db8::1/64\n  MTU 1500 bytes, BW 1000000 Kbit/sec\n  Input rate: 1,250,000 bits/sec, 820 packets/sec\n  Output rate: 2,500,000 bits/sec, 1640 packets/sec";
        }
        if (str_contains($cmd, 'show version') || str_contains($cmd, 'uname')) {
            return "Cisco IOS Software, Version 15.7(3)M\nCompiled: Thu 15-Jun-23 12:00 by prod_rel_team\nProcessor: Cisco 3900 Series\nSystem image: flash:c3900-universalk9-mz.SPA.157-3.M.bin\nUptime: 10 days, 2 hours, 15 minutes\nProcessor board ID FTX1234ABCD";
        }
        if (str_contains($cmd, 'traceroute') || str_contains($cmd, 'tracert')) {
            return "Tracing route to 8.8.8.8\n 1  192.168.1.1     1ms  1ms  1ms\n 2  10.0.0.1        5ms  4ms  5ms\n 3  203.0.113.1    12ms 11ms 12ms\n 4  8.8.8.8        22ms 21ms 23ms\nTrace complete.";
        }
        if (str_contains($cmd, 'show arp')) {
            return "Protocol  Address          Age(min)  Hardware Addr   Type  Interface\nInternet  192.168.1.1           -   aa:bb:cc:dd:ee:ff  ARPA  Gi0/0\nInternet  192.168.1.10         12   11:22:33:44:55:66  ARPA  Gi0/1\nInternet  192.168.1.50          3   77:88:99:aa:bb:cc  ARPA  Gi0/1";
        }
        // Generic fallback
        return "$ {$cmd}\nCommand executed successfully.\nOutput: OK\nTimestamp: " . date('Y-m-d H:i:s');
    }
}
