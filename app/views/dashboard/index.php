<?php $pageTitle = 'Dashboard'; ?>
<div class="page-header">
  <div><h1 class="page-title">Dashboard</h1><p class="page-sub">Real-time network overview</p></div>
  <div class="page-actions">
    <span class="live-badge"><span class="pulse-dot"></span>Live</span>
  </div>
</div>

<!-- WIDGETS -->
<div class="widgets-grid">
  <div class="widget glass" data-widget="total-devices">
    <div class="widget-icon purple"><i class="fas fa-server"></i></div>
    <div class="widget-body"><div class="widget-label">Total Devices</div><div class="widget-value" id="w-total"><?= $deviceStats['total'] ?? 0 ?></div></div>
    <div class="widget-trend up"><i class="fas fa-arrow-up"></i> All</div>
  </div>
  <div class="widget glass" data-widget="online">
    <div class="widget-icon green"><i class="fas fa-circle"></i></div>
    <div class="widget-body"><div class="widget-label">Online Devices</div><div class="widget-value" id="w-online"><?= $deviceStats['online'] ?? 0 ?></div></div>
    <div class="widget-trend up" id="w-online-pct">—</div>
  </div>
  <div class="widget glass" data-widget="cpu">
    <div class="widget-icon blue"><i class="fas fa-microchip"></i></div>
    <div class="widget-body"><div class="widget-label">Avg CPU Usage</div><div class="widget-value" id="w-cpu"><?= $aggMetrics['avg_cpu'] ?? 0 ?>%</div></div>
    <div class="widget-spark"><canvas id="spark-cpu" width="80" height="30"></canvas></div>
  </div>
  <div class="widget glass" data-widget="ram">
    <div class="widget-icon orange"><i class="fas fa-memory"></i></div>
    <div class="widget-body"><div class="widget-label">Avg RAM Usage</div><div class="widget-value" id="w-ram"><?= $aggMetrics['avg_ram'] ?? 0 ?>%</div></div>
    <div class="widget-spark"><canvas id="spark-ram" width="80" height="30"></canvas></div>
  </div>
  <div class="widget glass" data-widget="traffic">
    <div class="widget-icon teal"><i class="fas fa-exchange-alt"></i></div>
    <div class="widget-body"><div class="widget-label">Network Load</div><div class="widget-value" id="w-traffic">—</div></div>
    <div class="widget-trend" id="w-traffic-unit">MB/s</div>
  </div>
  <div class="widget glass" data-widget="packets">
    <div class="widget-icon red"><i class="fas fa-bolt"></i></div>
    <div class="widget-body"><div class="widget-label">Packet Rate</div><div class="widget-value" id="w-packets">—</div></div>
    <div class="widget-trend" id="w-pkt-unit">pkt/s</div>
  </div>
</div>

<!-- CHARTS ROW -->
<div class="charts-row">
  <div class="chart-card glass">
    <div class="chart-header"><h3><i class="fas fa-chart-area"></i> Live Traffic</h3><div class="chart-legend"><span class="leg-dot green"></span>In <span class="leg-dot blue"></span>Out</div></div>
    <canvas id="chart-traffic" height="100"></canvas>
  </div>
  <div class="chart-card glass">
    <div class="chart-header"><h3><i class="fas fa-bolt"></i> Packet Analytics</h3></div>
    <canvas id="chart-packets" height="100"></canvas>
  </div>
</div>

<!-- DEVICE ACTIVITY + COMMAND PANEL -->
<div class="bottom-row">

  <!-- DEVICE TABLE -->
  <div class="table-card glass">
    <div class="card-header"><h3><i class="fas fa-server"></i> Device Activity</h3><a href="<?= APP_URL ?>/dashboard/devices" class="btn-link">View All</a></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Device</th><th>Type</th><th>IP</th><th>Status</th><th>CPU</th><th>RAM</th></tr></thead>
        <tbody id="device-tbody">
        <?php foreach (array_slice($devices, 0, 6) as $d): ?>
        <tr data-device-id="<?= $d['id'] ?>">
          <td><div class="dev-name"><div class="dev-icon type-<?= $d['type'] ?>"><i class="fas <?= match($d['type']) { 'router'=>'fa-router','switch'=>'fa-project-diagram','server'=>'fa-server','pc'=>'fa-desktop','eve-ng'=>'fa-flask', default=>'fa-network-wired'} ?>"></i></div><?= htmlspecialchars($d['name']) ?></div></td>
          <td><span class="type-badge"><?= ucfirst($d['type']) ?></span></td>
          <td class="mono"><?= htmlspecialchars($d['ip_address']) ?></td>
          <td><span class="status-pill <?= $d['status'] ?>"><?= ucfirst($d['status']) ?></span></td>
          <td><div class="mini-bar"><div class="mini-fill cpu-fill" style="width:<?= $d['cpu_usage'] ?? 0 ?>%"></div></div><span class="mini-val"><?= $d['cpu_usage'] ?? 0 ?>%</span></td>
          <td><div class="mini-bar"><div class="mini-fill ram-fill" style="width:<?= $d['ram_usage'] ?? 0 ?>%"></div></div><span class="mini-val"><?= $d['ram_usage'] ?? 0 ?>%</span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- COMMAND TERMINAL -->
  <div class="terminal-card glass">
    <div class="card-header"><h3><i class="fas fa-terminal"></i> Command Terminal</h3><span class="live-badge sm"><span class="pulse-dot"></span>Ready</span></div>
    <div class="term-device-select">
      <select id="cmd-device" class="select-dark">
        <option value="">— Select Device (optional) —</option>
        <?php foreach ($devices as $d): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?> (<?= $d['ip_address'] ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="term-output" id="term-out"><div class="term-welcome">IPv6Pro Terminal v2.0 — Type a command below<br><span class="term-muted">Available: ping, show ip route, show interface, show version, traceroute, show arp</span></div></div>
    <div class="term-input-row">
      <span class="term-prompt">$</span>
      <input type="text" id="term-input" placeholder="Enter command..." autocomplete="off" spellcheck="false">
      <button id="term-send" onclick="executeCommand()"><i class="fas fa-play"></i></button>
    </div>
    <div class="term-save-row">
      <input type="text" id="term-save-name" placeholder="Save as... (optional name)">
      <button class="btn-save" onclick="saveAndExecute()"><i class="fas fa-save"></i> Save & Run</button>
    </div>
  </div>

</div>
