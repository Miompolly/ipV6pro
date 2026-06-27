<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Device;
use App\Models\Metric;
use App\Models\Alert;
use App\Models\Log;

class DashboardController extends Controller {
    public function index(): void {
        $this->requireAuth();
        $uid     = $_SESSION['user_id'];
        $device  = new Device();
        $metric  = new Metric();
        $alert   = new Alert();

        $deviceStats  = $device->getStats($uid);
        $aggMetrics   = $metric->getAggregated($uid);
        $alerts       = $alert->getForUser($uid, true);
        $alertCount   = $alert->countUnread($uid);
        $devices      = $device->getByUser($uid);
        $csrf         = $this->csrfToken();

        $this->view('dashboard.index', compact('deviceStats', 'aggMetrics', 'alerts', 'alertCount', 'devices', 'csrf'));
    }

    public function analytics(): void {
        $this->requireAuth();
        $uid     = $_SESSION['user_id'];
        $metric  = new Metric();
        $device  = new Device();
        $alert   = new Alert();

        $alertCount  = $alert->countUnread($uid);
        $devices     = $device->getByUser($uid);
        $csrf        = $this->csrfToken();

        $this->view('dashboard.analytics', compact('devices', 'alertCount', 'csrf'));
    }

    public function logs(): void {
        $this->requireAuth();
        $uid   = $_SESSION['user_id'];
        $log   = new Log();
        $alert = new Alert();

        $level      = $this->sanitize($_GET['level'] ?? '');
        $logs       = $log->getRecent($uid, 100, $level);
        $logCounts  = $log->countByLevel($uid);
        $alertCount = $alert->countUnread($uid);
        $csrf       = $this->csrfToken();

        $this->view('dashboard.logs', compact('logs', 'logCounts', 'alertCount', 'level', 'csrf'));
    }
}
