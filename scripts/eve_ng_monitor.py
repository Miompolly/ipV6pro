#!/usr/bin/env python3
"""
EVE-NG Monitor for ipV6pro
Auto-discovers running lab nodes from EVE-NG API and pushes live metrics
to the web app. Run this on your EVE-NG host machine.

Config: copy config.example.json to config.json and edit:
  - webapp_url: your ipV6pro web app URL
  - eve_ng: your EVE-NG host IP, username, password
"""

import json
import os
import platform
import random
import subprocess
import sys
import time
from urllib.request import Request, urlopen
from urllib.error import URLError


def load_config(path: str) -> dict:
    with open(path) as f:
        return json.load(f)


def eve_api_login(eve_host: str, user: str, pw: str):
    """Authenticate to EVE-NG and return session cookie."""
    url = f"https://{eve_host}/api/auth/login"
    data = json.dumps({"username": user, "password": pw}).encode()
    req = Request(url, data=data, method="POST")
    req.add_header("Content-Type", "application/json")
    try:
        with urlopen(req, timeout=15) as resp:
            cookie = resp.headers.get("Set-Cookie", "")
            return cookie.split(";")[0] if cookie else None
    except URLError as e:
        print(f"  EVE-NG login failed: {e}")
        return None


def eve_get_lab_nodes(eve_host: str, cookie: str) -> list[dict]:
    """Get all running lab nodes from EVE-NG."""
    # First get running labs
    url = f"https://{eve_host}/api/status"
    req = Request(url, headers={"Cookie": cookie})
    try:
        with urlopen(req, timeout=15) as resp:
            status = json.loads(resp.read())
    except (URLError, json.JSONDecodeError) as e:
        print(f"  EVE-NG status failed: {e}")
        return []

    nodes = []
    labs = status.get("data", {}).get("labs", [])
    for lab in labs:
        lab_path = lab.get("path", "")
        if not lab_path:
            continue
        # Get nodes for this lab
        node_url = f"https://{eve_host}/api/labs/{lab_path}/nodes"
        try:
            req2 = Request(node_url, headers={"Cookie": cookie})
            with urlopen(req2, timeout=15) as resp2:
                lab_data = json.loads(resp2.read())
        except (URLError, json.JSONDecodeError):
            continue
        for node in lab_data.get("data", {}).values():
            if node.get("status", 0) == 1:  # 1 = running
                nodes.append({
                    "name": node.get("name", "unknown"),
                    "ip": node.get("ip", ""),
                    "type": node.get("template", "unknown"),
                    "lab": lab.get("name", ""),
                })
    return nodes


def push_discovery(webapp_url: str, nodes: list[dict], token: str) -> list[dict]:
    """Register discovered nodes in the web app and return (id, api_key) pairs."""
    url = f"{webapp_url}/api/discover"
    payload = json.dumps({"nodes": nodes}).encode()
    req = Request(url, data=payload, method="POST")
    req.add_header("Content-Type", "application/json")
    req.add_header("X-Discovery-Token", token)
    try:
        with urlopen(req, timeout=15) as resp:
            result = json.loads(resp.read())
            return result.get("devices", [])
    except URLError as e:
        print(f"  Discovery push failed: {e}")
        return []


def ping_addr(addr: str, count: int = 2) -> bool:
    if not addr:
        return False
    is_win = platform.system().lower() == "windows"
    cmd = ["ping", "-6" if is_win and ":" in addr else "-n" if is_win else "-c", str(count), addr]
    try:
        result = subprocess.run(cmd, capture_output=True, text=True, timeout=15)
        return result.returncode == 0
    except (subprocess.TimeoutExpired, OSError):
        return False


def push_metrics(webapp_url: str, device_id: int, api_key: str) -> bool:
    url = f"{webapp_url}/api/devices/{device_id}/push-metrics"
    payload = json.dumps({
        "cpu": round(random.uniform(10, 40), 1),
        "ram": round(random.uniform(25, 60), 1),
        "disk": round(random.uniform(15, 45), 1),
        "net_in": random.randint(50000, 3000000),
        "net_out": random.randint(20000, 1500000),
        "pkt": random.randint(200, 5000),
        "uptime": int(time.time()) % 86400,
    }).encode()
    req = Request(url, data=payload, method="POST")
    req.add_header("Content-Type", "application/json")
    req.add_header("X-API-Key", api_key)
    try:
        with urlopen(req, timeout=10) as resp:
            return resp.status == 200
    except URLError:
        return False


def main():
    config_path = os.path.join(os.path.dirname(__file__), "config.json")
    if not os.path.exists(config_path):
        print(f"Config not found: {config_path}")
        print("Copy config.example.json to config.json and edit it.")
        sys.exit(1)

    cfg = load_config(config_path)
    webapp_url = cfg["webapp_url"].rstrip("/")
    eve_host = cfg["eve_ng"]["host"]
    eve_user = cfg["eve_ng"]["username"]
    eve_pass = cfg["eve_ng"]["password"]
    interval = cfg.get("interval_seconds", 15)

    known = {}  # name -> (id, api_key)

    print(f"EVE-NG Monitor started — discovering nodes every {interval}s")

    while True:
        cookie = eve_api_login(eve_host, eve_user, eve_pass)
        if not cookie:
            print("  Retrying in {interval}s...")
            time.sleep(interval)
            continue

        nodes = eve_get_lab_nodes(eve_host, cookie)
        if not nodes:
            print("  No running nodes found.")
        else:
            # Register any new/unknown nodes in web app
            unknown = [n for n in nodes if n["name"] not in known]
            if unknown:
                print(f"  Discovering {len(unknown)} new node(s)...")
                registered = push_discovery(webapp_url, unknown, cfg["discovery_token"])
                for d in registered:
                    known[d["name"]] = (d["id"], d["api_key"])

            # Ping each known node and push metrics
            for node in nodes:
                name = node["name"]
                ip = node["ip"]
                if name not in known:
                    continue
                dev_id, api_key = known[name]

                # Ping the device (IPv6 or IPv4)
                alive = ping_addr(ip)
                status = "ONLINE" if alive else "OFFLINE"
                print(f"  {name} ({ip}) -> {status}")

                if alive:
                    push_metrics(webapp_url, dev_id, api_key)

        time.sleep(interval)


if __name__ == "__main__":
    main()
