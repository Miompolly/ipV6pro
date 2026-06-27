// ============================================
// HOME PAGE SCRIPT — IPv6Pro
// ============================================

document.addEventListener("DOMContentLoaded", () => {
  initTerminalSimulation();
  initStatsFluctuation();
});

// SIMULATED TERMINAL WINDOW TYPING
function initTerminalSimulation() {
  const terminal = document.getElementById("term-output");
  if (!terminal) return;

  const sessionList = [
    {
      cmd: "ipv6pro --status",
      output: [
        "System Engine: ACTIVE",
        "API Service: Listening on port 80/443 (Dual Stack)",
        "Database Engine: MySQL v8.0.33 (Connected)",
        "Registered Nodes: 5 connected, 4 online",
        "Real-Time Stream: Active",
        "Dual-Stack IPv6 Routing: ENABLED"
      ]
    },
    {
      cmd: "ping6 -c 3 2001:db8::1",
      output: [
        "PING 2001:db8::1 (2001:db8::1) 56 data bytes",
        "64 bytes from 2001:db8::1: icmp_seq=1 ttl=64 time=0.92 ms",
        "64 bytes from 2001:db8::1: icmp_seq=2 ttl=64 time=1.15 ms",
        "64 bytes from 2001:db8::1: icmp_seq=3 ttl=64 time=0.88 ms",
        "",
        "--- 2001:db8::1 ping statistics ---",
        "3 packets transmitted, 3 received, 0% packet loss, time 2002ms",
        "rtt min/avg/max/mdev = 0.880/0.983/1.150/0.119 ms"
      ]
    },
    {
      cmd: "show devices status",
      output: [
        "+-------------------+----------+------------------+---------+",
        "| Name              | Type     | IP Address       | Status  |",
        "+-------------------+----------+------------------+---------+",
        "| Core Router R1    | Router   | 2001:db8::1      | ONLINE  |",
        "| Distribution SW1  | Switch   | 2001:db8::2      | ONLINE  |",
        "| Web Server 01     | Server   | 2001:db8::10     | ONLINE  |",
        "| Workstation PC1   | PC       | 2001:db8::50     | WARNING |",
        "| EVE-NG Lab Node   | EVE-NG   | 2001:db8::100    | OFFLINE |",
        "+-------------------+----------+------------------+---------+"
      ]
    }
  ];

  let currentSession = 0;

  function runSession() {
    terminal.innerHTML = ""; // Clear terminal
    const session = sessionList[currentSession];
    
    // Create prompt line
    const promptLine = document.createElement("div");
    promptLine.className = "term-line";
    promptLine.innerHTML = '<span style="color:#00F5A0;">$ </span><span class="cmd-text"></span><span class="cursor" style="background:#00F5A0; width:8px; height:15px; display:inline-block; vertical-align:middle; animation: blink 1s infinite;">&nbsp;</span>';
    terminal.appendChild(promptLine);
    
    const cmdTextEl = promptLine.querySelector(".cmd-text");
    const cursor = promptLine.querySelector(".cursor");
    
    let charIdx = 0;
    
    // Type out the command character by character
    function typeChar() {
      if (charIdx < session.cmd.length) {
        cmdTextEl.textContent += session.cmd.charAt(charIdx);
        charIdx++;
        setTimeout(typeChar, 70 + Math.random() * 40);
      } else {
        // Remove blinking cursor from prompt line
        cursor.remove();
        setTimeout(showOutput, 300);
      }
    }

    // Display the simulated output lines
    function showOutput() {
      let lineIdx = 0;
      
      function printNextLine() {
        if (lineIdx < session.output.length) {
          const lineEl = document.createElement("div");
          lineEl.className = "term-line";
          lineEl.textContent = session.output[lineIdx];
          terminal.appendChild(lineEl);
          terminal.scrollTop = terminal.scrollHeight;
          lineIdx++;
          setTimeout(printNextLine, 150);
        } else {
          // Finished session, print final blank line and prompt spacing
          const nextPromptSpacer = document.createElement("div");
          nextPromptSpacer.innerHTML = "<br>";
          terminal.appendChild(nextPromptSpacer);
          terminal.scrollTop = terminal.scrollHeight;
          
          // Wait 4 seconds, then transition to next command
          currentSession = (currentSession + 1) % sessionList.length;
          setTimeout(runSession, 4000);
        }
      }
      printNextLine();
    }

    typeChar();
  }

  // Inject blink animation styles
  const style = document.createElement("style");
  style.innerHTML = "@keyframes blink { 0%,100% {opacity:0} 50% {opacity:1} }";
  document.head.appendChild(style);

  runSession();
}

// LIVE STATS FLUCTUATION
function initStatsFluctuation() {
  const hDevices = document.getElementById("h-devices");
  const hPackets = document.getElementById("h-packets");
  
  const lsCpu = document.getElementById("ls-cpu");
  const lsCpuVal = document.getElementById("ls-cpu-val");
  
  const lsRam = document.getElementById("ls-ram");
  const lsRamVal = document.getElementById("ls-ram-val");
  
  const lsNet = document.getElementById("ls-net");
  const lsNetVal = document.getElementById("ls-net-val");
  
  const lsDisk = document.getElementById("ls-disk");
  const lsDiskVal = document.getElementById("ls-disk-val");

  setInterval(() => {
    // Fluctuate devices online: 242-249
    if (hDevices) {
      hDevices.textContent = 242 + Math.floor(Math.random() * 8);
    }
    
    // Fluctuate packet rate: 1.15M to 1.35M
    if (hPackets) {
      hPackets.textContent = (1.15 + Math.random() * 0.2).toFixed(2) + "M";
    }

    // Fluctuate CPU: 38% - 50%
    if (lsCpu && lsCpuVal) {
      const cpu = 38 + Math.floor(Math.random() * 13);
      lsCpu.style.width = cpu + "%";
      lsCpuVal.textContent = cpu + "%";
    }

    // Fluctuate RAM: 58% - 63%
    if (lsRam && lsRamVal) {
      const ram = 58 + Math.floor(Math.random() * 6);
      lsRam.style.width = ram + "%";
      lsRamVal.textContent = ram + "%";
    }

    // Fluctuate Net Load: 68% - 78%
    if (lsNet && lsNetVal) {
      const net = 68 + Math.floor(Math.random() * 11);
      lsNet.style.width = net + "%";
      lsNetVal.textContent = net + "%";
    }

    // Fluctuate Disk: 36% - 39%
    if (lsDisk && lsDiskVal) {
      const disk = 36 + Math.floor(Math.random() * 4);
      lsDisk.style.width = disk + "%";
      lsDiskVal.textContent = disk + "%";
    }
  }, 2500);
}
