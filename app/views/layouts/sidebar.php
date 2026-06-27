<?php $user = $_SESSION['user'] ?? []; $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <span class="brand-icon"><i class="fas fa-network-wired"></i></span>
    <span class="brand-text">IPv6<span class="accent">Pro</span></span>
    <button class="sidebar-close" onclick="toggleSidebar()"><i class="fas fa-times"></i></button>
  </div>

  <div class="sidebar-user">
    <div class="user-avatar"><?= strtoupper(substr($user['name'] ?? 'U', 0, 2)) ?></div>
    <div class="user-info"><div class="user-name"><?= htmlspecialchars($user['name'] ?? '') ?></div><div class="user-role badge-<?= $user['role'] ?? 'operator' ?>"><?= ucfirst($user['role'] ?? 'operator') ?></div></div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="<?= APP_URL ?>/dashboard" class="nav-item <?= str_ends_with($currentPath, 'dashboard') ? 'active' : '' ?>">
      <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
    </a>
    <a href="<?= APP_URL ?>/dashboard/devices" class="nav-item <?= str_contains($currentPath, 'devices') ? 'active' : '' ?>">
      <i class="fas fa-server"></i><span>Devices</span>
      <span class="nav-badge" id="sb-online-count">—</span>
    </a>
    <a href="<?= APP_URL ?>/dashboard/analytics" class="nav-item <?= str_contains($currentPath, 'analytics') ? 'active' : '' ?>">
      <i class="fas fa-chart-area"></i><span>Analytics</span>
    </a>
    <a href="<?= APP_URL ?>/dashboard/logs" class="nav-item <?= str_contains($currentPath, 'logs') ? 'active' : '' ?>">
      <i class="fas fa-scroll"></i><span>Logs</span>
    </a>
    <div class="nav-section-label">System</div>
    <a href="<?= APP_URL ?>/logout" class="nav-item nav-logout">
      <i class="fas fa-sign-out-alt"></i><span>Logout</span>
    </a>
  </nav>

  <div class="sidebar-status">
    <div class="status-dot online"></div>
    <span id="sb-status-text">Platform Online</span>
  </div>
</aside>

<!-- MAIN CONTENT AREA -->
<div class="main-area">

<!-- TOP NAVBAR -->
<header class="topbar">
  <button class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
  <div class="topbar-search">
    <i class="fas fa-search"></i>
    <input type="text" placeholder="Search devices, logs, commands..." id="global-search">
  </div>
  <div class="topbar-right">
    <div class="topbar-time" id="topbar-clock"></div>
    <div class="notif-wrapper">
      <button class="icon-btn" id="notif-btn" onclick="toggleNotifPanel()">
        <i class="fas fa-bell"></i>
        <span class="notif-badge" id="notif-count" style="display:none">0</span>
      </button>
      <div class="notif-panel" id="notif-panel">
        <div class="notif-header">
          <span>Notifications</span>
          <button onclick="markAllRead()" class="btn-text">Mark all read</button>
        </div>
        <div class="notif-list" id="notif-list"><div class="notif-empty">No new alerts</div></div>
      </div>
    </div>
    <div class="topbar-avatar"><?= strtoupper(substr($user['name'] ?? 'U', 0, 2)) ?></div>
  </div>
</header>

<!-- PAGE CONTENT -->
<main class="page-content">
