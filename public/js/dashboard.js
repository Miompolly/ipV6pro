// ============================================
// DASHBOARD CLIENT SCRIPT — IPv6Pro
// ============================================

const REFRESH_INTERVAL = 2000;
const API_PREFIX = '/ipV6pro/public';
const CSRF_HEADER_NAME = 'X-CSRF-TOKEN';

// CSRF Token reader
const getCsrfToken = () => {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
};

// Global chart instances
let trafficChartInstance = null;
let packetChartInstance = null;
let trafficChartBigInstance = null;
let packetChartBigInstance = null;
let statusPieInstance = null;

// Sparkline history buffers
const sparklineHistory = {
  cpu: Array(10).fill(0),
  ram: Array(10).fill(0)
};

document.addEventListener("DOMContentLoaded", () => {
  initClock();
  initSidebarMobile();
  initNotificationsDropdown();
  
  // Page-specific initializations
  const pagePath = window.location.pathname;
  if (pagePath.includes('/dashboard/devices')) {
    initDevicesPage();
  } else if (pagePath.includes('/dashboard/analytics')) {
    initAnalyticsPage();
  } else if (pagePath.includes('/dashboard/logs')) {
    initLogsPage();
  } else if (pagePath.includes('/dashboard')) {
    initIndexPage();
  }
});

// Helper: AJAX Request wrapper with CSRF
async function apiRequest(url, method = 'GET', body = null) {
  const headers = {
    'X-Requested-With': 'XMLHttpRequest'
  };
  
  const csrf = getCsrfToken();
  if (csrf) {
    headers[CSRF_HEADER_NAME] = csrf;
  }

  const options = { method, headers };

  if (body) {
    if (body instanceof FormData) {
      options.body = body;
    } else {
      headers['Content-Type'] = 'application/json';
      options.body = JSON.stringify(body);
    }
  }

  try {
    const response = await fetch(API_PREFIX + url, options);
    if (!response.ok) {
      const errData = await response.json().catch(() => ({}));
      throw new Error(errData.error || `HTTP error! status: ${response.status}`);
    }
    return await response.json();
  } catch (error) {
    console.error(`API Request Error [${method} ${url}]:`, error);
    throw error;
  }
}

// 1. SYSTEM CLOCK
function initClock() {
  const clockEl = document.getElementById("topbar-clock");
  if (!clockEl) return;
  
  const updateClock = () => {
    const now = new Date();
    clockEl.textContent = now.toLocaleTimeString();
  };
  
  updateClock();
  setInterval(updateClock, 1000);
}

// 2. SIDEBAR COLLAPSE FOR MOBILE
function toggleSidebar() {
  const sidebar = document.getElementById("sidebar");
  if (sidebar) {
    sidebar.classList.toggle("open");
  }
}

function initSidebarMobile() {
  // Close sidebar on navigation on mobile
  const navItems = document.querySelectorAll(".sidebar-nav .nav-item");
  navItems.forEach(item => {
    item.addEventListener("click", () => {
      const sidebar = document.getElementById("sidebar");
      if (sidebar && window.innerWidth <= 992) {
        sidebar.classList.remove("open");
      }
    });
  });
}

// 3. NOTIFICATION PANEL
function toggleNotifPanel() {
  const panel = document.getElementById("notif-panel");
  if (panel) {
    panel.classList.toggle("show");
  }
}

function initNotificationsDropdown() {
  // Fetch initial alerts
  fetchAlerts();
  
  // Periodically fetch alerts
  setInterval(fetchAlerts, 5000);

  // Close panel on clicking outside
  document.addEventListener("click", (e) => {
    const wrapper = document.querySelector(".notif-wrapper");
    const panel = document.getElementById("notif-panel");
    if (wrapper && panel && !wrapper.contains(e.target)) {
      panel.classList.remove("show");
    }
  });
}

async function fetchAlerts() {
  try {
    const data = await apiRequest('/api/alerts');
    const badge = document.getElementById("notif-count");
    const list = document.getElementById("notif-list");
    
    // Update badge count
    if (badge) {
      if (data.count > 0) {
        badge.textContent = data.count;
        badge.style.display = 'flex';
      } else {
        badge.style.display = 'none';
      }
    }
    
    // Update Sidebar Online Count Badge as well
    const sidebarCount = document.getElementById("sb-online-count");
    const statsData = await fetchStatsSilent();
    if (sidebarCount && statsData && statsData.devices) {
      sidebarCount.textContent = `${statsData.devices.online}/${statsData.devices.total}`;
    }

    if (!list) return;

    if (data.alerts.length === 0) {
      list.innerHTML = '<div class="notif-empty"><i class="fas fa-bell-slash"></i>No new alerts</div>';
      return;
    }

    list.innerHTML = data.alerts.map(a => `
      <div class="notif-item" onclick="markRead(${a.id}, event)">
        <div class="notif-item-icon ${a.severity}">
          <i class="fas ${a.type === 'offline' ? 'fa-unlink' : 'fa-exclamation-triangle'}"></i>
        </div>
        <div class="notif-item-content">
          <div class="notif-item-title">${escapeHtml(a.title)}</div>
          <div class="notif-item-msg">${escapeHtml(a.message)}</div>
          <div class="notif-item-time">${formatTime(a.created_at)}</div>
        </div>
      </div>
    `).join('');

  } catch (err) {
    console.error("Failed to load alerts", err);
  }
}

async function fetchStatsSilent() {
  try {
    const res = await fetch(API_PREFIX + '/api/stats', {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    return await res.json();
  } catch (e) {
    return null;
  }
}

async function markRead(id, e) {
  if (e) e.stopPropagation();
  try {
    await apiRequest(`/api/alerts/${id}/read`, 'POST');
    fetchAlerts();
  } catch (err) {
    alert("Could not mark alert as read.");
  }
}

async function markAllRead() {
  try {
    await apiRequest('/api/alerts/read-all', 'POST');
    fetchAlerts();
  } catch (err) {
    alert("Could not mark all alerts as read.");
  }
}

// 4. INDEX PAGE (DASHBOARD REAL-TIME STATS)
function initIndexPage() {
  setupIndexCharts();
  
  // Initial load
  pollIndexData();
  
  // Set polling interval
  setInterval(pollIndexData, REFRESH_INTERVAL);

  // Shell terminal enter key binder
  const input = document.getElementById("term-input");
  if (input) {
    input.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        executeCommand();
      }
    });
  }

  // Global search binder for dashboard device table
  const searchInput = document.getElementById("global-search");
  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      const query = e.target.value.toLowerCase();
      const rows = document.querySelectorAll("#device-tbody tr");
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? "" : "none";
      });
    });
  }
}

async function pollIndexData() {
  try {
    const data = await apiRequest('/api/stats');
    
    // Update Widget Values
    document.getElementById("w-total").textContent = data.devices.total;
    document.getElementById("w-online").textContent = data.devices.online;
    
    const onlinePct = data.devices.total > 0 ? Math.round((data.devices.online / data.devices.total) * 100) : 0;
    document.getElementById("w-online-pct").textContent = `${onlinePct}%`;

    document.getElementById("w-cpu").textContent = `${data.cpu}%`;
    document.getElementById("w-ram").textContent = `${data.ram}%`;
    
    // Format traffic
    const formattedTraffic = formatBytes(data.traffic);
    document.getElementById("w-traffic").textContent = formattedTraffic.value;
    document.getElementById("w-traffic-unit").textContent = formattedTraffic.unit;
    
    document.getElementById("w-packets").textContent = data.packets.toLocaleString();
    
    // Update sparkline buffers
    updateSparklineBuffer(data.cpu, data.ram);

    // Fetch and update charts series
    const chartData = await apiRequest('/api/charts');
    updateIndexCharts(chartData);

    // Fetch and update device table live stats
    const deviceData = await apiRequest('/api/devices');
    updateIndexDeviceTable(deviceData.devices);

  } catch (err) {
    console.error("Polling error", err);
    const sbStatus = document.getElementById("sb-status-text");
    if (sbStatus) {
      sbStatus.textContent = "Reconnecting...";
      document.querySelector(".sidebar-status .status-dot").className = "status-dot offline";
    }
  }
}

function updateSparklineBuffer(cpu, ram) {
  sparklineHistory.cpu.push(cpu);
  sparklineHistory.cpu.shift();
  
  sparklineHistory.ram.push(ram);
  sparklineHistory.ram.shift();
  
  drawSparkline("spark-cpu", sparklineHistory.cpu, "#3B82F6");
  drawSparkline("spark-ram", sparklineHistory.ram, "#F59E0B");
}

function drawSparkline(canvasId, data, color) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;
  
  const ctx = canvas.getContext("2d");
  const width = canvas.width;
  const height = canvas.height;
  
  ctx.clearRect(0, 0, width, height);
  
  if (data.length < 2) return;
  
  ctx.beginPath();
  ctx.strokeStyle = color;
  ctx.lineWidth = 1.5;
  ctx.lineJoin = "round";
  
  const step = width / (data.length - 1);
  
  for (let i = 0; i < data.length; i++) {
    // Map 0-100 values to height-2 pixels boundary
    const x = i * step;
    const y = height - 2 - ((data[i] / 100) * (height - 4));
    
    if (i === 0) {
      ctx.moveTo(x, y);
    } else {
      ctx.lineTo(x, y);
    }
  }
  ctx.stroke();
}

function setupIndexCharts() {
  const ctxTraffic = document.getElementById("chart-traffic");
  if (ctxTraffic) {
    trafficChartInstance = new Chart(ctxTraffic, {
      type: 'line',
      data: {
        labels: Array(20).fill(''),
        datasets: [
          {
            label: 'Inbound',
            data: Array(20).fill(0),
            borderColor: '#00F5A0',
            backgroundColor: 'rgba(0, 245, 160, 0.05)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 0
          },
          {
            label: 'Outbound',
            data: Array(20).fill(0),
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.05)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 0
          }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { display: false },
          y: {
            grid: { color: 'rgba(255, 255, 255, 0.04)' },
            ticks: {
              color: '#94A3B8',
              font: { family: 'Courier New' },
              callback: function(value) { return formatBytes(value).value + formatBytes(value).unit; }
            }
          }
        }
      }
    });
  }

  const ctxPackets = document.getElementById("chart-packets");
  if (ctxPackets) {
    packetChartInstance = new Chart(ctxPackets, {
      type: 'line',
      data: {
        labels: Array(20).fill(''),
        datasets: [{
          label: 'Packet Rate',
          data: Array(20).fill(0),
          borderColor: '#FF3B5C',
          backgroundColor: 'rgba(255, 59, 92, 0.05)',
          borderWidth: 2,
          fill: true,
          tension: 0.4,
          pointRadius: 0
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { display: false },
          y: {
            grid: { color: 'rgba(255, 255, 255, 0.04)' },
            ticks: {
              color: '#94A3B8',
              font: { family: 'Courier New' },
              callback: function(value) { return value >= 1000 ? (value/1000).toFixed(1) + 'k' : value; }
            }
          }
        }
      }
    });
  }
}

function updateIndexCharts(data) {
  if (trafficChartInstance) {
    trafficChartInstance.data.labels = data.labels;
    trafficChartInstance.data.datasets[0].data = data.netIn;
    trafficChartInstance.data.datasets[1].data = data.netOut;
    trafficChartInstance.update('none');
  }
  if (packetChartInstance) {
    packetChartInstance.data.labels = data.labels;
    packetChartInstance.data.datasets[0].data = data.packets;
    packetChartInstance.update('none');
  }
}

function updateIndexDeviceTable(devices) {
  const tbody = document.getElementById("device-tbody");
  if (!tbody) return;

  // Update rows values dynamically instead of replacing html to prevent flickering
  devices.slice(0, 6).forEach(d => {
    const row = tbody.querySelector(`tr[data-device-id="${d.id}"]`);
    if (row) {
      // Update status pill
      const statusPill = row.querySelector(".status-pill");
      if (statusPill) {
        statusPill.className = `status-pill ${d.status}`;
        statusPill.textContent = capitalizeFirstLetter(d.status);
      }
      
      // Update CPU mini bar
      const cpuBar = row.querySelector(".cpu-fill");
      const cpuVal = row.querySelector(".cpu-fill").parentElement.nextElementSibling;
      if (cpuBar && cpuVal) {
        const usage = d.status === 'offline' ? 0 : d.cpu_usage;
        cpuBar.style.width = `${usage}%`;
        cpuVal.textContent = `${usage}%`;
      }
      
      // Update RAM mini bar
      const ramBar = row.querySelector(".ram-fill");
      const ramVal = row.querySelector(".ram-fill").parentElement.nextElementSibling;
      if (ramBar && ramVal) {
        const usage = d.status === 'offline' ? 0 : d.ram_usage;
        ramBar.style.width = `${usage}%`;
        ramVal.textContent = `${usage}%`;
      }
    }
  });
}

// 5. SHELL TERMINAL ACTIONS
async function executeCommand() {
  const input = document.getElementById("term-input");
  const deviceSelect = document.getElementById("cmd-device");
  const termOut = document.getElementById("term-out");
  const sendBtn = document.getElementById("term-send");

  if (!input || !termOut) return;
  
  const cmd = input.value.trim();
  if (!cmd) return;

  const deviceId = deviceSelect ? deviceSelect.value : "";
  const welcome = termOut.querySelector(".term-welcome");
  if (welcome) welcome.remove();

  // Append user command
  const userLine = document.createElement("div");
  userLine.className = "term-line";
  userLine.innerHTML = `<span style="color:#00F5A0;">$ </span><span>${escapeHtml(cmd)}</span>`;
  termOut.appendChild(userLine);
  
  input.value = "";
  termOut.scrollTop = termOut.scrollHeight;

  // Toggle sending state
  if (sendBtn) sendBtn.disabled = true;

  try {
    const formData = new FormData();
    formData.append("command", cmd);
    if (deviceId) formData.append("device_id", deviceId);
    formData.append("_csrf_token", getCsrfToken());

    const res = await apiRequest('/commands/execute', 'POST', formData);
    
    // Append simulated output
    const outputLine = document.createElement("pre");
    outputLine.style.margin = "0.25rem 0 1rem";
    outputLine.style.whiteSpace = "pre-wrap";
    outputLine.style.fontFamily = "inherit";
    outputLine.style.color = res.exitCode === 0 ? "#00F5A0" : "#FF3B5C";
    outputLine.textContent = res.output;
    termOut.appendChild(outputLine);

  } catch (err) {
    const errLine = document.createElement("div");
    errLine.style.color = "#FF3B5C";
    errLine.style.marginBottom = "1rem";
    errLine.textContent = `Error: ${err.message}`;
    termOut.appendChild(errLine);
  } finally {
    if (sendBtn) sendBtn.disabled = false;
    termOut.scrollTop = termOut.scrollHeight;
  }
}

async function saveAndExecute() {
  const saveInput = document.getElementById("term-save-name");
  const saveName = saveInput ? saveInput.value.trim() : "";
  if (!saveName) {
    alert("Please enter a name to save the command.");
    return;
  }

  const input = document.getElementById("term-input");
  const deviceSelect = document.getElementById("cmd-device");
  const termOut = document.getElementById("term-out");

  if (!input || !termOut) return;
  const cmd = input.value.trim();
  if (!cmd) {
    alert("Please enter a command to execute.");
    return;
  }

  const deviceId = deviceSelect ? deviceSelect.value : "";
  
  try {
    const formData = new FormData();
    formData.append("command", cmd);
    formData.append("save_name", saveName);
    if (deviceId) formData.append("device_id", deviceId);
    formData.append("_csrf_token", getCsrfToken());

    const res = await apiRequest('/commands/execute', 'POST', formData);
    
    const welcome = termOut.querySelector(".term-welcome");
    if (welcome) welcome.remove();

    const userLine = document.createElement("div");
    userLine.className = "term-line";
    userLine.innerHTML = `<span style="color:#00F5A0;">$ [Saved: ${escapeHtml(saveName)}] ${escapeHtml(cmd)}</span>`;
    termOut.appendChild(userLine);

    const outputLine = document.createElement("pre");
    outputLine.style.margin = "0.25rem 0 1rem";
    outputLine.style.whiteSpace = "pre-wrap";
    outputLine.style.fontFamily = "inherit";
    outputLine.style.color = res.exitCode === 0 ? "#00F5A0" : "#FF3B5C";
    outputLine.textContent = res.output;
    termOut.appendChild(outputLine);

    if (saveInput) saveInput.value = "";
    input.value = "";
  } catch (err) {
    alert(err.message);
  } finally {
    termOut.scrollTop = termOut.scrollHeight;
  }
}

// 6. DEVICES PAGE CRUD
function initDevicesPage() {
  initDeviceFilters();
  
  // Form listener
  const form = document.getElementById("device-form");
  if (form) {
    form.addEventListener("submit", handleDeviceFormSubmit);
  }

  // Global search for devices page
  const searchInput = document.getElementById("device-search");
  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      const query = e.target.value.toLowerCase();
      const cards = document.querySelectorAll(".device-card");
      cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(query) ? "" : "none";
      });
    });
  }

  // Poll live device data
  pollDevicesPageData();
  setInterval(pollDevicesPageData, REFRESH_INTERVAL);
}

async function pollDevicesPageData() {
  try {
    const data = await apiRequest('/api/devices');
    const cards = document.querySelectorAll(".device-card");
    if (!cards.length) return;

    data.devices.forEach(d => {
      const card = document.querySelector(`.device-card[data-device-id="${d.id}"]`);
      if (!card) return;

      // Update data-status attribute (for filter persistence)
      card.dataset.status = d.status;

      // Update status pill
      const pill = card.querySelector(".status-pill");
      if (pill) {
        pill.className = `status-pill ${d.status}`;
        pill.textContent = capitalizeFirstLetter(d.status);
      }

      // Update or create metrics section
      let metrics = card.querySelector(".dc-metrics");
      if (d.status === 'offline') {
        if (metrics) metrics.style.display = 'none';
      } else {
        if (metrics) {
          metrics.style.display = '';
          const cpuFill = metrics.querySelector('.dcm-fill');
          const cpuVal = metrics.querySelector('.dcm-val');
          if (cpuFill) cpuFill.style.width = `${d.cpu_usage || 0}%`;
          if (cpuVal) cpuVal.textContent = `${d.cpu_usage || 0}%`;
          const ramFills = metrics.querySelectorAll('.dcm-fill');
          const ramVals = metrics.querySelectorAll('.dcm-val');
          if (ramFills[1]) ramFills[1].style.width = `${d.ram_usage || 0}%`;
          if (ramVals[1]) ramVals[1].textContent = `${d.ram_usage || 0}%`;
          // Update bar colors based on threshold
          if (cpuFill) cpuFill.style.background = (d.cpu_usage || 0) > 80 ? '#FF3B5C' : '#00F5A0';
          if (ramFills[1]) ramFills[1].style.background = (d.ram_usage || 0) > 80 ? '#FF3B5C' : '#3B82F6';
        }
      }
    });
  } catch (err) {
    console.error("Devices polling error", err);
  }
}

function initDeviceFilters() {
  const filterBtns = document.querySelectorAll(".filter-btn");
  filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      // Toggle active class
      filterBtns.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      
      const filter = btn.getAttribute("data-filter");
      const cards = document.querySelectorAll(".device-card");
      
      cards.forEach(card => {
        const status = card.getAttribute("data-status");
        if (filter === "all" || status === filter) {
          card.style.display = "";
        } else {
          card.style.display = "none";
        }
      });
    });
  });
}

function openModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.classList.add("show");
  
  // If adding, reset form fields
  if (id === 'add-device-modal') {
    document.getElementById("modal-title").textContent = "Add Device";
    document.getElementById("device-id").value = "";
    document.getElementById("device-form").reset();
    document.getElementById("status-field").style.display = "none";
  }
}

function closeModal(id) {
  const modal = document.getElementById(id);
  if (modal) {
    modal.classList.remove("show");
  }
}

function editDevice(device) {
  openModal('add-device-modal');
  
  // Set header
  document.getElementById("modal-title").textContent = "Edit Device";
  
  // Populate form
  document.getElementById("device-id").value = device.id;
  document.getElementById("f-name").value = device.name;
  document.getElementById("f-type").value = device.type;
  document.getElementById("f-ip").value = device.ip_address;
  document.getElementById("f-ipv6").value = device.ipv6_address || "";
  document.getElementById("f-mac").value = device.mac_address || "";
  document.getElementById("f-loc").value = device.location || "";
  document.getElementById("f-os").value = device.os_version || "";
  document.getElementById("f-status").value = device.status || "offline";
  
  // Show status select
  document.getElementById("status-field").style.display = "flex";
}

async function deleteDevice(id, name) {
  if (!confirm(`Are you sure you want to delete device: "${name}"?`)) return;
  
  try {
    const formData = new FormData();
    formData.append("_csrf_token", getCsrfToken());
    
    await apiRequest(`/devices/${id}/delete`, 'POST', formData);
    window.location.reload();
  } catch (err) {
    alert(`Could not delete device: ${err.message}`);
  }
}

async function handleDeviceFormSubmit(e) {
  e.preventDefault();
  
  const form = e.target;
  const deviceId = document.getElementById("device-id").value;
  const formData = new FormData(form);
  
  const url = deviceId ? `/devices/${deviceId}/update` : '/devices';
  
  try {
    await apiRequest(url, 'POST', formData);
    closeModal('add-device-modal');
    window.location.reload();
  } catch (err) {
    alert(`Error saving device: ${err.message}`);
  }
}

// 7. ANALYTICS PAGE (CHARTS DEEP DIVE)
function initAnalyticsPage() {
  setupAnalyticsCharts();
  
  // Initial poll
  pollAnalyticsData();
  
  // Poll data
  setInterval(pollAnalyticsData, REFRESH_INTERVAL);

  const deviceSelect = document.getElementById("analytics-device");
  if (deviceSelect) {
    deviceSelect.addEventListener("change", pollAnalyticsData);
  }
}

async function pollAnalyticsData() {
  try {
    const deviceSelect = document.getElementById("analytics-device");
    const deviceId = deviceSelect ? deviceSelect.value : "all";
    
    // Fetch stats
    const statsData = await apiRequest('/api/stats');
    
    // Fetch charts
    const chartData = await apiRequest('/api/charts');

    // Fetch device status split
    const devData = await apiRequest('/api/devices');
    
    let filteredIn = statsData.traffic * 0.6; // Mock distribution
    let filteredOut = statsData.traffic * 0.4;
    let filteredPkt = statsData.packets;
    let filteredCpu = statsData.cpu;

    if (deviceId !== 'all') {
      const targetId = parseInt(deviceId);
      const dev = devData.devices.find(d => d.id === targetId);
      if (dev) {
        filteredCpu = dev.status === 'offline' ? 0 : dev.cpu_usage;
        filteredPkt = dev.status === 'offline' ? 0 : dev.packet_rate;
        // Mock division for device inbound/outbound
        filteredIn = dev.status === 'offline' ? 0 : (dev.network_in || 0);
        filteredOut = dev.status === 'offline' ? 0 : (dev.network_out || 0);
      } else {
        filteredCpu = filteredPkt = filteredIn = filteredOut = 0;
      }
    }

    // Update widgets
    const inTraffic = formatBytes(filteredIn);
    const outTraffic = formatBytes(filteredOut);
    document.getElementById("an-in").textContent = `${inTraffic.value} ${inTraffic.unit}`;
    document.getElementById("an-out").textContent = `${outTraffic.value} ${outTraffic.unit}`;
    document.getElementById("an-pkt").textContent = `${filteredPkt.toLocaleString()} pkt/s`;
    document.getElementById("an-cpu").textContent = `${filteredCpu}%`;

    // Update large line charts
    if (trafficChartBigInstance) {
      trafficChartBigInstance.data.labels = chartData.labels;
      trafficChartBigInstance.data.datasets[0].data = chartData.netIn.map(val => deviceId === 'all' ? val : val * 0.12);
      trafficChartBigInstance.data.datasets[1].data = chartData.netOut.map(val => deviceId === 'all' ? val : val * 0.08);
      trafficChartBigInstance.update('none');
    }

    if (packetChartBigInstance) {
      packetChartBigInstance.data.labels = chartData.labels;
      packetChartBigInstance.data.datasets[0].data = chartData.packets.map(val => deviceId === 'all' ? val : val * 0.15);
      packetChartBigInstance.update('none');
    }

    // Update status distribution pie
    if (statusPieInstance) {
      const counts = { online: 0, offline: 0, warning: 0, error: 0 };
      devData.devices.forEach(d => {
        if (counts[d.status] !== undefined) counts[d.status]++;
      });
      
      statusPieInstance.data.datasets[0].data = [counts.online, counts.warning, counts.error, counts.offline];
      statusPieInstance.update('none');
    }

  } catch (err) {
    console.error("Analytics polling error", err);
  }
}

function setupAnalyticsCharts() {
  const ctxTrafficBig = document.getElementById("chart-traffic-big");
  if (ctxTrafficBig) {
    trafficChartBigInstance = new Chart(ctxTrafficBig, {
      type: 'line',
      data: {
        labels: Array(20).fill(''),
        datasets: [
          {
            label: 'Inbound',
            data: Array(20).fill(0),
            borderColor: '#00F5A0',
            backgroundColor: 'rgba(0, 245, 160, 0.05)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
          },
          {
            label: 'Outbound',
            data: Array(20).fill(0),
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.05)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
          }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { labels: { color: '#FFF' } } },
        scales: {
          x: { ticks: { color: '#94A3B8' }, grid: { color: 'rgba(255, 255, 255, 0.04)' } },
          y: {
            grid: { color: 'rgba(255, 255, 255, 0.04)' },
            ticks: {
              color: '#94A3B8',
              callback: function(value) { return formatBytes(value).value + ' ' + formatBytes(value).unit; }
            }
          }
        }
      }
    });
  }

  const ctxPacketsBig = document.getElementById("chart-packets-big");
  if (ctxPacketsBig) {
    packetChartBigInstance = new Chart(ctxPacketsBig, {
      type: 'bar',
      data: {
        labels: Array(20).fill(''),
        datasets: [{
          label: 'Packets Per Second',
          data: Array(20).fill(0),
          backgroundColor: 'rgba(139, 92, 246, 0.65)',
          borderColor: '#8B5CF6',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { ticks: { color: '#94A3B8' }, grid: { display: false } },
          y: {
            grid: { color: 'rgba(255, 255, 255, 0.04)' },
            ticks: { color: '#94A3B8' }
          }
        }
      }
    });
  }

  const ctxStatusPie = document.getElementById("chart-status-pie");
  if (ctxStatusPie) {
    statusPieInstance = new Chart(ctxStatusPie, {
      type: 'doughnut',
      data: {
        labels: ['Online', 'Warning', 'Error', 'Offline'],
        datasets: [{
          data: [0, 0, 0, 0],
          backgroundColor: ['#00F5A0', '#F59E0B', '#FF3B5C', '#94A3B8'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'right',
            labels: { color: '#FFF', font: { weight: '600' } }
          }
        },
        cutout: '70%'
      }
    });
  }
}

// 8. LOGS PAGE FILTERING
function initLogsPage() {
  // Logs page filtering is primarily server-side via GET request,
  // so no extensive JS logic is required. We just register a log filter log helper
  console.log("Logs page initialized");
}

// UTILITIES
function formatBytes(bytes, decimals = 2) {
  if (bytes === 0) return { value: '0', unit: 'B' };
  const k = 1024;
  const dm = decimals < 0 ? 0 : decimals;
  const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return {
    value: parseFloat((bytes / Math.pow(k, i)).toFixed(dm)),
    unit: sizes[i]
  };
}

function formatTime(dateTimeStr) {
  const date = new Date(dateTimeStr);
  return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}

function escapeHtml(string) {
  const matchHtmlRegExp = /["'&<>]/;
  const str = '' + string;
  const match = matchHtmlRegExp.exec(str);
  if (!match) return str;

  let escape;
  let html = '';
  let index = 0;
  let lastIndex = 0;

  for (index = match.index; index < str.length; index++) {
    switch (str.charCodeAt(index)) {
      case 34: escape = '&quot;'; break; // "
      case 38: escape = '&amp;'; break;  // &
      case 39: escape = '&#39;'; break;  // '
      case 60: escape = '&lt;'; break;   // <
      case 62: escape = '&gt;'; break;   // >
      default: continue;
    }

    if (lastIndex !== index) {
      html += str.substring(lastIndex, index);
    }
    lastIndex = index + 1;
    html += escape;
  }

  return lastIndex !== index ? html + str.substring(lastIndex, index) : html;
}

function capitalizeFirstLetter(string) {
  return string.charAt(0).toUpperCase() + string.slice(1);
}
