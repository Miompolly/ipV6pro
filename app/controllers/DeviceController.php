<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Device;
use App\Models\Alert;
use App\Models\Log;

class DeviceController extends Controller {
    private Device $device;
    private Log $log;
    private Alert $alert;

    public function __construct() {
        $this->device = new Device();
        $this->log    = new Log();
        $this->alert  = new Alert();
    }

    public function index(): void {
        $this->requireAuth();
        $uid        = $_SESSION['user_id'];
        $devices    = $this->device->getByUser($uid);
        $alertCount = $this->alert->countUnread($uid);
        $csrf       = $this->csrfToken();
        $this->view('dashboard.devices', compact('devices', 'alertCount', 'csrf'));
    }

    public function store(): void {
        $this->requireAuth();
        $this->verifyCsrf();
        $uid = $_SESSION['user_id'];

        $data = [
            'user_id'      => $uid,
            'name'         => $this->sanitize($_POST['name'] ?? ''),
            'type'         => $this->sanitize($_POST['type'] ?? 'other'),
            'ip_address'   => $this->sanitize($_POST['ip_address'] ?? ''),
            'ipv6_address' => $this->sanitize($_POST['ipv6_address'] ?? ''),
            'mac_address'  => $this->sanitize($_POST['mac_address'] ?? ''),
            'location'     => $this->sanitize($_POST['location'] ?? ''),
            'os_version'   => $this->sanitize($_POST['os_version'] ?? ''),
        ];

        if (!filter_var($data['ip_address'], FILTER_VALIDATE_IP)) {
            $this->json(['error' => 'Invalid IP address'], 422); return;
        }

        $id = $this->device->create($data);
        $this->log->write('info', "Device added: {$data['name']}", 'device', $id, $uid);
        $this->json(['success' => true, 'id' => $id]);
    }

    public function update(int $id): void {
        $this->requireAuth();
        $this->verifyCsrf();
        $uid    = $_SESSION['user_id'];
        $device = $this->device->findById($id);

        if (!$device || $device['user_id'] != $uid) { $this->json(['error' => 'Not found'], 404); return; }

        $data = [
            'name'         => $this->sanitize($_POST['name'] ?? $device['name']),
            'type'         => $this->sanitize($_POST['type'] ?? $device['type']),
            'ip_address'   => $this->sanitize($_POST['ip_address'] ?? $device['ip_address']),
            'ipv6_address' => $this->sanitize($_POST['ipv6_address'] ?? ''),
            'mac_address'  => $this->sanitize($_POST['mac_address'] ?? ''),
            'location'     => $this->sanitize($_POST['location'] ?? ''),
            'os_version'   => $this->sanitize($_POST['os_version'] ?? ''),
            'status'       => $this->sanitize($_POST['status'] ?? $device['status']),
        ];

        $this->device->update($id, $data);
        $this->log->write('info', "Device updated: {$data['name']}", 'device', $id, $uid);
        $this->json(['success' => true]);
    }

    public function destroy(int $id): void {
        $this->requireAuth();
        $this->verifyCsrf();
        $uid    = $_SESSION['user_id'];
        $device = $this->device->findById($id);

        if (!$device || $device['user_id'] != $uid) { $this->json(['error' => 'Not found'], 404); return; }

        $this->device->delete($id);
        $this->log->write('warning', "Device deleted: {$device['name']}", 'device', null, $uid);
        $this->json(['success' => true]);
    }
}
