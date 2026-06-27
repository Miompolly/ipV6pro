<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IPv6Pro — Real-Time Data Exchange Platform</title>
<link rel="stylesheet" href="<?= APP_URL ?>/css/home.css?v=<?= filemtime(APP_ROOT . '/public/css/home.css') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- NAV -->
<nav class="nav">
  <div class="nav-inner">
    <a href="/" class="nav-logo"><span class="logo-icon"><i class="fas fa-network-wired"></i></span>IPv6<span class="accent">Pro</span></a>
    <ul class="nav-links">
      <li><a href="#features">Features</a></li>
      <li><a href="#stats">Live Stats</a></li>
      <li><a href="#how">How It Works</a></li>
    </ul>
    <div class="nav-actions">
      <a href="<?= APP_URL ?>/login" class="btn btn-ghost">Sign In</a>
      <a href="<?= APP_URL ?>/register" class="btn btn-primary">Get Started</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg">
    <div class="grid-overlay"></div>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
  </div>
  <div class="hero-content">
    <div class="badge"><span class="pulse-dot"></span>Live Platform — Real-Time Network Intelligence</div>
    <h1>Monitor Every Packet.<br><span class="gradient-text">Control Every Device.</span></h1>
    <p class="hero-sub">Enterprise-grade real-time data exchange platform for routers, switches, servers, EVE-NG labs, and terminals. Full IPv6 support.</p>
    <div class="hero-actions">
      <a href="<?= APP_URL ?>/register" class="btn btn-primary btn-lg"><i class="fas fa-rocket"></i> Launch Platform</a>
      <a href="<?= APP_URL ?>/login" class="btn btn-outline btn-lg"><i class="fas fa-sign-in-alt"></i> Sign In</a>
    </div>
    <div class="hero-stats">
      <div class="hstat"><span class="hstat-num" id="h-devices">247</span><span class="hstat-label">Devices Online</span></div>
      <div class="hstat-div"></div>
      <div class="hstat"><span class="hstat-num" id="h-packets">1.2M</span><span class="hstat-label">Packets/sec</span></div>
      <div class="hstat-div"></div>
      <div class="hstat"><span class="hstat-num">99.9%</span><span class="hstat-label">Uptime SLA</span></div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="terminal-window">
      <div class="terminal-bar"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span><span class="term-title">IPv6Pro Terminal</span></div>
      <div class="terminal-body" id="term-output"></div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="features" id="features">
  <div class="section-header"><span class="section-badge">Capabilities</span><h2>Everything You Need</h2><p>Unified platform for network monitoring, command execution, and real-time analytics.</p></div>
  <div class="features-grid">
    <div class="feat-card"><div class="feat-icon green"><i class="fas fa-chart-line"></i></div><h3>Real-Time Metrics</h3><p>CPU, RAM, disk, network I/O and packet rates updated every 2 seconds via live polling.</p></div>
    <div class="feat-card"><div class="feat-icon blue"><i class="fas fa-terminal"></i></div><h3>Live Command Execution</h3><p>Execute commands on routers, switches and servers directly from the browser terminal.</p></div>
    <div class="feat-card"><div class="feat-icon purple"><i class="fas fa-shield-alt"></i></div><h3>Security Alerts</h3><p>Instant notifications for failed logins, threshold violations, and device anomalies.</p></div>
    <div class="feat-card"><div class="feat-icon orange"><i class="fas fa-project-diagram"></i></div><h3>EVE-NG Integration</h3><p>Connect to your EVE-NG lab nodes and manage virtual network topologies in real-time.</p></div>
    <div class="feat-card"><div class="feat-icon red"><i class="fas fa-chart-bar"></i></div><h3>Traffic Analytics</h3><p>Interactive Chart.js graphs showing traffic patterns, device activity, and packet analytics.</p></div>
    <div class="feat-card"><div class="feat-icon teal"><i class="fas fa-globe"></i></div><h3>Full IPv6 Support</h3><p>Native dual-stack IPv4/IPv6 support for all connected devices and management interfaces.</p></div>
  </div>
</section>

<!-- LIVE STATS -->
<section class="lstats" id="stats">
  <div class="section-header"><span class="section-badge">Live Dashboard</span><h2>Platform Statistics</h2></div>
  <div class="lstats-grid">
    <div class="lstat-card"><div class="lstat-label"><i class="fas fa-microchip"></i> CPU Usage</div><div class="lstat-bar-wrap"><div class="lstat-bar green" id="ls-cpu" style="width:45%"></div></div><div class="lstat-val" id="ls-cpu-val">45%</div></div>
    <div class="lstat-card"><div class="lstat-label"><i class="fas fa-memory"></i> RAM Usage</div><div class="lstat-bar-wrap"><div class="lstat-bar blue" id="ls-ram" style="width:60%"></div></div><div class="lstat-val" id="ls-ram-val">60%</div></div>
    <div class="lstat-card"><div class="lstat-label"><i class="fas fa-network-wired"></i> Network Load</div><div class="lstat-bar-wrap"><div class="lstat-bar purple" id="ls-net" style="width:72%"></div></div><div class="lstat-val" id="ls-net-val">72%</div></div>
    <div class="lstat-card"><div class="lstat-label"><i class="fas fa-hdd"></i> Disk I/O</div><div class="lstat-bar-wrap"><div class="lstat-bar orange" id="ls-disk" style="width:38%"></div></div><div class="lstat-val" id="ls-disk-val">38%</div></div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="how" id="how">
  <div class="section-header"><span class="section-badge">Integration</span><h2>How It Works</h2></div>
  <div class="how-steps">
    <div class="how-step"><div class="step-num">01</div><h3>Connect Devices</h3><p>Register routers, switches, servers or EVE-NG nodes using IP address and API key.</p></div>
    <div class="how-arrow"><i class="fas fa-arrow-right"></i></div>
    <div class="how-step"><div class="step-num">02</div><h3>Push Metrics</h3><p>Devices push real-time metrics via REST API or agent. Data flows in every 2 seconds.</p></div>
    <div class="how-arrow"><i class="fas fa-arrow-right"></i></div>
    <div class="how-step"><div class="step-num">03</div><h3>Visualize & Act</h3><p>Monitor live charts, execute commands, view logs, and respond to alerts instantly.</p></div>
  </div>
</section>

<!-- CTA -->


<!-- FOOTER -->
<footer class="footer">
  <div class="footer-inner">
    <div class="nav-logo"><span class="logo-icon"><i class="fas fa-network-wired"></i></span>IPv6<span class="accent">Pro</span></div>
    <p>© <?= date('Y') ?> IPv6Pro. Real-Time Data Exchange Platform. Built with PHP MVC.</p>
  </div>
</footer>

<script src="<?= APP_URL ?>/js/home.js"></script>
</body>
</html>
