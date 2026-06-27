<?php $pageTitle = 'Devices'; ?>
<div class="page-header">
  <div><h1 class="page-title">Device Management</h1><p class="page-sub">Manage all connected network devices</p></div>
  <button class="btn btn-primary" onclick="openModal('add-device-modal')"><i class="fas fa-plus"></i> Add Device</button>
</div>

<!-- DEVICE FILTERS -->
<div class="filter-bar glass">
  <button class="filter-btn active" data-filter="all">All</button>
  <button class="filter-btn" data-filter="online">Online</button>
  <button class="filter-btn" data-filter="offline">Offline</button>
  <button class="filter-btn" data-filter="warning">Warning</button>
  <div class="filter-search"><i class="fas fa-search"></i><input type="text" id="device-search" placeholder="Search devices..."></div>
</div>

<!-- DEVICES GRID -->
<div class="devices-grid" id="devices-grid">
<?php foreach ($devices as $d): ?>
<div class="device-card glass" data-status="<?= $d['status'] ?>" data-device-id="<?= $d['id'] ?>">
  <div class="dc-header">
    <div class="dc-icon type-<?= $d['type'] ?>"><i class="fas <?= match($d['type']) { 'router'=>'fa-router','switch'=>'fa-project-diagram','server'=>'fa-server','pc'=>'fa-desktop','eve-ng'=>'fa-flask','terminal'=>'fa-terminal', default=>'fa-network-wired'} ?>"></i></div>
    <div class="dc-meta">
      <div class="dc-name"><?= htmlspecialchars($d['name']) ?></div>
      <div class="dc-type"><?= ucfirst($d['type']) ?></div>
    </div>
    <span class="status-pill <?= $d['status'] ?>"><?= ucfirst($d['status']) ?></span>
  </div>
  <div class="dc-body">
    <div class="dc-info"><i class="fas fa-network-wired"></i><?= htmlspecialchars($d['ip_address']) ?></div>
    <?php if ($d['ipv6_address']): ?><div class="dc-info small"><i class="fas fa-globe"></i><?= htmlspecialchars($d['ipv6_address']) ?></div><?php endif; ?>
    <?php if ($d['location']): ?><div class="dc-info"><i class="fas fa-map-marker-alt"></i><?= htmlspecialchars($d['location']) ?></div><?php endif; ?>
  </div>
  <?php if ($d['status'] !== 'offline'): ?>
  <div class="dc-metrics">
    <div class="dcm"><span class="dcm-label">CPU</span><div class="dcm-bar"><div class="dcm-fill" style="width:<?= $d['cpu_usage'] ?? 0 ?>%;background:<?= ($d['cpu_usage'] ?? 0) > 80 ? '#FF3B5C' : '#00F5A0' ?>"></div></div><span class="dcm-val"><?= $d['cpu_usage'] ?? 0 ?>%</span></div>
    <div class="dcm"><span class="dcm-label">RAM</span><div class="dcm-bar"><div class="dcm-fill" style="width:<?= $d['ram_usage'] ?? 0 ?>%;background:<?= ($d['ram_usage'] ?? 0) > 80 ? '#FF3B5C' : '#3B82F6' ?>"></div></div><span class="dcm-val"><?= $d['ram_usage'] ?? 0 ?>%</span></div>
  </div>
  <?php endif; ?>
  <div class="dc-actions">
    <button class="btn-icon edit" onclick="editDevice(<?= htmlspecialchars(json_encode($d)) ?>)" title="Edit"><i class="fas fa-edit"></i></button>
    <button class="btn-icon delete" onclick="deleteDevice(<?= $d['id'] ?>, '<?= htmlspecialchars($d['name']) ?>')" title="Delete"><i class="fas fa-trash"></i></button>
  </div>
</div>
<?php endforeach; ?>
</div>

<!-- ADD/EDIT MODAL -->
<div class="modal-overlay" id="add-device-modal">
  <div class="modal glass">
    <div class="modal-header"><h2 id="modal-title">Add Device</h2><button onclick="closeModal('add-device-modal')"><i class="fas fa-times"></i></button></div>
    <form id="device-form" class="modal-form">
      <input type="hidden" id="device-id" name="device_id">
      <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $csrf ?>">
      <div class="form-row">
        <div class="field"><label>Device Name</label><input type="text" name="name" id="f-name" required placeholder="Core Router R1"></div>
        <div class="field"><label>Type</label>
          <select name="type" id="f-type">
            <option value="router">Router</option><option value="switch">Switch</option><option value="server">Server</option>
            <option value="pc">PC / Workstation</option><option value="eve-ng">EVE-NG Node</option><option value="terminal">Terminal</option><option value="other">Other</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="field"><label>IPv4 Address</label><input type="text" name="ip_address" id="f-ip" required placeholder="192.168.1.1"></div>
        <div class="field"><label>IPv6 Address</label><input type="text" name="ipv6_address" id="f-ipv6" placeholder="2001:db8::1"></div>
      </div>
      <div class="form-row">
        <div class="field"><label>MAC Address</label><input type="text" name="mac_address" id="f-mac" placeholder="aa:bb:cc:dd:ee:ff"></div>
        <div class="field"><label>Location</label><input type="text" name="location" id="f-loc" placeholder="DC-Rack-A1"></div>
      </div>
      <div class="form-row">
        <div class="field"><label>OS / Version</label><input type="text" name="os_version" id="f-os" placeholder="Cisco IOS 15.7"></div>
        <div class="field" id="status-field" style="display:none"><label>Status</label>
          <select name="status" id="f-status"><option value="online">Online</option><option value="offline">Offline</option><option value="warning">Warning</option><option value="error">Error</option></select>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" onclick="closeModal('add-device-modal')">Cancel</button>
        <button type="submit" class="btn btn-primary" id="device-submit-btn"><i class="fas fa-save"></i> Save Device</button>
      </div>
    </form>
  </div>
</div>
