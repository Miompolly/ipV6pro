<?php $pageTitle = 'Logs';
$levelCounts = [];
foreach ($logCounts as $lc) $levelCounts[$lc['level']] = $lc['cnt'];
?>
<div class="page-header">
  <div><h1 class="page-title">System Logs</h1><p class="page-sub">Events, errors, security alerts and warnings</p></div>
</div>

<!-- LOG LEVEL FILTERS -->
<div class="log-filters">
  <a href="?level=" class="log-filter-btn <?= !$level ? 'active' : '' ?>">All <span class="lf-count"><?= array_sum($levelCounts) ?></span></a>
  <a href="?level=info" class="log-filter-btn info <?= $level === 'info' ? 'active' : '' ?>"><i class="fas fa-info-circle"></i> Info <span class="lf-count"><?= $levelCounts['info'] ?? 0 ?></span></a>
  <a href="?level=warning" class="log-filter-btn warning <?= $level === 'warning' ? 'active' : '' ?>"><i class="fas fa-exclamation-triangle"></i> Warning <span class="lf-count"><?= $levelCounts['warning'] ?? 0 ?></span></a>
  <a href="?level=error" class="log-filter-btn error <?= $level === 'error' ? 'active' : '' ?>"><i class="fas fa-times-circle"></i> Error <span class="lf-count"><?= $levelCounts['error'] ?? 0 ?></span></a>
  <a href="?level=critical" class="log-filter-btn critical <?= $level === 'critical' ? 'active' : '' ?>"><i class="fas fa-skull"></i> Critical <span class="lf-count"><?= $levelCounts['critical'] ?? 0 ?></span></a>
  <a href="?level=security" class="log-filter-btn security <?= $level === 'security' ? 'active' : '' ?>"><i class="fas fa-shield-alt"></i> Security <span class="lf-count"><?= $levelCounts['security'] ?? 0 ?></span></a>
</div>

<!-- LOGS TABLE -->
<div class="table-card glass">
  <div class="table-wrap">
    <table class="data-table logs-table">
      <thead>
        <tr><th>Time</th><th>Level</th><th>Category</th><th>Device</th><th>Message</th></tr>
      </thead>
      <tbody>
      <?php if (empty($logs)): ?>
      <tr><td colspan="5" class="empty-row"><i class="fas fa-inbox"></i> No logs found</td></tr>
      <?php else: ?>
      <?php foreach ($logs as $log): ?>
      <tr class="log-row log-<?= $log['level'] ?>">
        <td class="log-time mono"><?= date('H:i:s', strtotime($log['created_at'])) ?><br><span class="log-date"><?= date('M d', strtotime($log['created_at'])) ?></span></td>
        <td><span class="level-pill <?= $log['level'] ?>"><?= match($log['level']) { 'info'=>'<i class="fas fa-info-circle"></i>', 'warning'=>'<i class="fas fa-exclamation-triangle"></i>', 'error'=>'<i class="fas fa-times-circle"></i>', 'critical'=>'<i class="fas fa-skull"></i>', 'security'=>'<i class="fas fa-shield-alt"></i>', default=>'' } ?> <?= ucfirst($log['level']) ?></span></td>
        <td><span class="cat-badge"><?= htmlspecialchars($log['category']) ?></span></td>
        <td><?= $log['device_name'] ? '<span class="dev-ref">'.htmlspecialchars($log['device_name']).'</span>' : '<span class="text-muted">System</span>' ?></td>
        <td class="log-msg"><?= htmlspecialchars($log['message']) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
