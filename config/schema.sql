-- ============================================
-- REAL-TIME DATA EXCHANGE PLATFORM - SCHEMA
-- ============================================

CREATE DATABASE IF NOT EXISTS ipv6pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ipv6pro;

-- USERS
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','operator','viewer') DEFAULT 'operator',
    avatar VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- SESSIONS
CREATE TABLE sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT,
    last_activity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB;

-- DEVICES
CREATE TABLE devices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    type ENUM('router','switch','server','pc','eve-ng','terminal','other') DEFAULT 'other',
    ip_address VARCHAR(45) NOT NULL,
    ipv6_address VARCHAR(128) DEFAULT NULL,
    mac_address VARCHAR(17) DEFAULT NULL,
    location VARCHAR(100) DEFAULT NULL,
    os_version VARCHAR(100) DEFAULT NULL,
    status ENUM('online','offline','warning','error') DEFAULT 'offline',
    last_seen DATETIME DEFAULT NULL,
    api_key VARCHAR(64) UNIQUE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_type (type),
    INDEX idx_ip (ip_address)
) ENGINE=InnoDB;

-- METRICS
CREATE TABLE metrics (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    device_id INT UNSIGNED NOT NULL,
    cpu_usage DECIMAL(5,2) DEFAULT 0.00,
    ram_usage DECIMAL(5,2) DEFAULT 0.00,
    disk_usage DECIMAL(5,2) DEFAULT 0.00,
    network_in BIGINT DEFAULT 0,
    network_out BIGINT DEFAULT 0,
    packet_rate INT DEFAULT 0,
    temperature DECIMAL(5,2) DEFAULT NULL,
    uptime INT DEFAULT 0,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE CASCADE,
    INDEX idx_device_id (device_id),
    INDEX idx_recorded_at (recorded_at)
) ENGINE=InnoDB;

-- COMMANDS
CREATE TABLE commands (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    device_id INT UNSIGNED DEFAULT NULL,
    name VARCHAR(100) DEFAULT NULL,
    command TEXT NOT NULL,
    output LONGTEXT DEFAULT NULL,
    status ENUM('pending','running','completed','failed') DEFAULT 'pending',
    exit_code INT DEFAULT NULL,
    execution_time DECIMAL(10,3) DEFAULT NULL,
    executed_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_device_id (device_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- LOGS
CREATE TABLE logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    device_id INT UNSIGNED DEFAULT NULL,
    user_id INT UNSIGNED DEFAULT NULL,
    level ENUM('info','warning','error','critical','security') DEFAULT 'info',
    category VARCHAR(50) DEFAULT 'system',
    message TEXT NOT NULL,
    context JSON DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_device_id (device_id),
    INDEX idx_level (level),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- ALERTS
CREATE TABLE alerts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    device_id INT UNSIGNED DEFAULT NULL,
    user_id INT UNSIGNED DEFAULT NULL,
    type ENUM('cpu','ram','disk','network','security','offline','custom') DEFAULT 'custom',
    severity ENUM('low','medium','high','critical') DEFAULT 'medium',
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    threshold_value DECIMAL(10,2) DEFAULT NULL,
    actual_value DECIMAL(10,2) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    is_resolved TINYINT(1) DEFAULT 0,
    resolved_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_device_id (device_id),
    INDEX idx_severity (severity),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- ============================================
-- SEED DATA
-- ============================================

INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@ipv6pro.local', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Operator One', 'operator@ipv6pro.local', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operator');

INSERT INTO devices (user_id, name, type, ip_address, ipv6_address, location, os_version, status, api_key) VALUES
(1, 'Core Router R1', 'router', '192.168.1.1', '2001:db8::1', 'DC-Rack-A1', 'Cisco IOS 15.7', 'online', 'apikey_router_r1_abc123def456'),
(1, 'Distribution SW1', 'switch', '192.168.1.2', '2001:db8::2', 'DC-Rack-A2', 'Cisco IOS 12.2', 'online', 'apikey_sw1_xyz789uvw012'),
(1, 'Web Server 01', 'server', '192.168.1.10', '2001:db8::10', 'DC-Rack-B1', 'Ubuntu 22.04 LTS', 'online', 'apikey_srv01_mno345pqr678'),
(1, 'Workstation PC1', 'pc', '192.168.1.50', '2001:db8::50', 'Office-Floor-2', 'Windows 11 Pro', 'warning', 'apikey_pc1_stu901vwx234'),
(1, 'EVE-NG Lab Node', 'eve-ng', '192.168.1.100', '2001:db8::100', 'Lab-Server', 'EVE-NG 5.0.1', 'offline', 'apikey_eve_yza567bcd890');

INSERT INTO metrics (device_id, cpu_usage, ram_usage, disk_usage, network_in, network_out, packet_rate, uptime) VALUES
(1, 23.5, 41.2, 18.0, 524288, 1048576, 1250, 864000),
(2, 8.1, 22.4, 12.5, 2097152, 4194304, 8900, 1728000),
(3, 67.3, 78.9, 45.2, 10485760, 5242880, 15600, 2592000),
(4, 45.0, 55.0, 62.1, 1048576, 524288, 3200, 43200),
(5, 0.0, 0.0, 0.0, 0, 0, 0, 0);

INSERT INTO logs (device_id, user_id, level, category, message) VALUES
(1, 1, 'info', 'network', 'BGP session established with peer 10.0.0.2'),
(3, 1, 'warning', 'performance', 'CPU usage exceeded 65% threshold'),
(3, 1, 'error', 'system', 'Disk I/O errors detected on /dev/sda'),
(2, 1, 'info', 'network', 'VLAN 100 configuration applied successfully'),
(1, 1, 'security', 'access', 'Failed SSH login attempt from 203.0.113.5'),
(NULL, 1, 'info', 'auth', 'Admin user logged in from 192.168.1.200');

INSERT INTO alerts (device_id, user_id, type, severity, title, message, threshold_value, actual_value) VALUES
(3, 1, 'cpu', 'high', 'High CPU Usage - Web Server 01', 'CPU usage has exceeded the 65% threshold', 65.00, 67.30),
(4, 1, 'ram', 'medium', 'Elevated RAM - Workstation PC1', 'RAM usage is above normal operating level', 50.00, 55.00),
(5, 1, 'offline', 'critical', 'Device Offline - EVE-NG Lab Node', 'Device has not responded for more than 5 minutes', NULL, NULL);
