<?php $pageTitle = 'Analytics'; ?>
<div class="page-header">
  <div><h1 class="page-title">Analytics</h1><p class="page-sub">Deep-dive traffic and performance analytics</p></div>
  <div class="page-actions">
    <select class="select-dark" id="analytics-device">
      <option value="all">All Devices</option>
      <?php foreach ($devices as $d): ?>
      <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <span class="live-badge"><span class="pulse-dot"></span>Live</span>
  </div>
</div>

<!-- ANALYTICS WIDGETS -->
<div class="widgets-grid">
  <div class="widget glass"><div class="widget-icon green"><i class="fas fa-arrow-down"></i></div><div class="widget-body"><div class="widget-label">Inbound Traffic</div><div class="widget-value" id="an-in">—</div></div></div>
  <div class="widget glass"><div class="widget-icon blue"><i class="fas fa-arrow-up"></i></div><div class="widget-body"><div class="widget-label">Outbound Traffic</div><div class="widget-value" id="an-out">—</div></div></div>
  <div class="widget glass"><div class="widget-icon purple"><i class="fas fa-bolt"></i></div><div class="widget-body"><div class="widget-label">Peak Packets/s</div><div class="widget-value" id="an-pkt">—</div></div></div>
  <div class="widget glass"><div class="widget-icon orange"><i class="fas fa-microchip"></i></div><div class="widget-body"><div class="widget-label">Avg CPU</div><div class="widget-value" id="an-cpu">—</div></div></div>
</div>

<!-- LARGE CHARTS -->
<div class="chart-card glass full-width">
  <div class="chart-header"><h3><i class="fas fa-chart-area"></i> Network Traffic — In / Out (bytes)</h3></div>
  <canvas id="chart-traffic-big" height="80"></canvas>
</div>

<div class="charts-row mt-4">
  <div class="chart-card glass">
    <div class="chart-header"><h3><i class="fas fa-chart-bar"></i> Packet Rate</h3></div>
    <canvas id="chart-packets-big" height="120"></canvas>
  </div>
  <div class="chart-card glass">
    <div class="chart-header"><h3><i class="fas fa-chart-pie"></i> Device Status Distribution</h3></div>
    <canvas id="chart-status-pie" height="120"></canvas>
  </div>
</div>
