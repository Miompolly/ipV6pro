-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 27, 2026 at 12:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ipv6pro`
--

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` int(10) UNSIGNED NOT NULL,
  `device_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `type` enum('cpu','ram','disk','network','security','offline','custom') DEFAULT 'custom',
  `severity` enum('low','medium','high','critical') DEFAULT 'medium',
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `threshold_value` decimal(10,2) DEFAULT NULL,
  `actual_value` decimal(10,2) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `is_resolved` tinyint(1) DEFAULT 0,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alerts`
--

INSERT INTO `alerts` (`id`, `device_id`, `user_id`, `type`, `severity`, `title`, `message`, `threshold_value`, `actual_value`, `is_read`, `is_resolved`, `resolved_at`, `created_at`) VALUES
(1, 3, 1, 'cpu', 'high', 'High CPU Usage - Web Server 01', 'CPU usage has exceeded the 65% threshold', 65.00, 67.30, 0, 0, NULL, '2026-06-24 15:48:48'),
(2, 4, 1, 'ram', 'medium', 'Elevated RAM - Workstation PC1', 'RAM usage is above normal operating level', 50.00, 55.00, 0, 0, NULL, '2026-06-24 15:48:48'),
(3, 5, 1, 'offline', 'critical', 'Device Offline - EVE-NG Lab Node', 'Device has not responded for more than 5 minutes', NULL, NULL, 0, 0, NULL, '2026-06-24 15:48:48');

-- --------------------------------------------------------

--
-- Table structure for table `commands`
--

CREATE TABLE `commands` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `device_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `command` text NOT NULL,
  `output` longtext DEFAULT NULL,
  `status` enum('pending','running','completed','failed') DEFAULT 'pending',
  `exit_code` int(11) DEFAULT NULL,
  `execution_time` decimal(10,3) DEFAULT NULL,
  `executed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `commands`
--

INSERT INTO `commands` (`id`, `user_id`, `device_id`, `name`, `command`, `output`, `status`, `exit_code`, `execution_time`, `executed_at`, `created_at`) VALUES
(1, 3, NULL, NULL, 'ping 2001:db8::100', 'PING 2001:db8::100: 56 data bytes\n64 bytes from 2001:db8::100: icmp_seq=0 ttl=55 time=12.4ms\n64 bytes from 2001:db8::100: icmp_seq=1 ttl=55 time=11.8ms\n64 bytes from 2001:db8::100: icmp_seq=2 ttl=55 time=13.1ms\n\n--- 2001:db8::100 ping statistics ---\n3 packets transmitted, 3 received, 0% packet loss\nround-trip min/avg/max = 11.8/12.4/13.1 ms', 'completed', 0, 0.023, '2026-06-25 17:23:23', '2026-06-25 15:23:23'),
(2, 3, NULL, NULL, 'ping 2001:db8::100', 'PING 2001:db8::100: 56 data bytes\n64 bytes from 2001:db8::100: icmp_seq=0 ttl=55 time=12.4ms\n64 bytes from 2001:db8::100: icmp_seq=1 ttl=55 time=11.8ms\n64 bytes from 2001:db8::100: icmp_seq=2 ttl=55 time=13.1ms\n\n--- 2001:db8::100 ping statistics ---\n3 packets transmitted, 3 received, 0% packet loss\nround-trip min/avg/max = 11.8/12.4/13.1 ms', 'completed', 0, 0.015, '2026-06-25 17:26:07', '2026-06-25 15:26:07'),
(3, 3, NULL, NULL, 'ping 2001:db8::100', 'PING 2001:db8::100: 56 data bytes\n64 bytes from 2001:db8::100: icmp_seq=0 ttl=55 time=12.4ms\n64 bytes from 2001:db8::100: icmp_seq=1 ttl=55 time=11.8ms\n64 bytes from 2001:db8::100: icmp_seq=2 ttl=55 time=13.1ms\n\n--- 2001:db8::100 ping statistics ---\n3 packets transmitted, 3 received, 0% packet loss\nround-trip min/avg/max = 11.8/12.4/13.1 ms', 'completed', 0, 0.010, '2026-06-25 17:33:09', '2026-06-25 15:33:09'),
(4, 3, NULL, NULL, '2001:db8:10::2, 2001:db8:20::5', '$ 2001:db8:10::2, 2001:db8:20::5\nCommand executed successfully.\nOutput: OK\nTimestamp: 2026-06-25 16:00:07', 'completed', 0, 0.000, '2026-06-25 18:00:07', '2026-06-25 16:00:07');

-- --------------------------------------------------------

--
-- Table structure for table `devices`
--

CREATE TABLE `devices` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('router','switch','server','pc','eve-ng','terminal','other') DEFAULT 'other',
  `ip_address` varchar(45) NOT NULL,
  `ipv6_address` varchar(128) DEFAULT NULL,
  `mac_address` varchar(17) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `os_version` varchar(100) DEFAULT NULL,
  `status` enum('online','offline','warning','error') DEFAULT 'offline',
  `last_seen` datetime DEFAULT NULL,
  `api_key` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `devices`
--

INSERT INTO `devices` (`id`, `user_id`, `name`, `type`, `ip_address`, `ipv6_address`, `mac_address`, `location`, `os_version`, `status`, `last_seen`, `api_key`, `created_at`, `updated_at`) VALUES
(1, 1, 'Core Router R1', 'router', '192.168.1.1', '2001:db8::1', NULL, 'DC-Rack-A1', 'Cisco IOS 15.7', 'online', NULL, 'apikey_router_r1_abc123def456', '2026-06-24 15:48:47', '2026-06-24 15:48:47'),
(2, 1, 'Distribution SW1', 'switch', '192.168.1.2', '2001:db8::2', NULL, 'DC-Rack-A2', 'Cisco IOS 12.2', 'online', NULL, 'apikey_sw1_xyz789uvw012', '2026-06-24 15:48:47', '2026-06-24 15:48:47'),
(3, 1, 'Web Server 01', 'server', '192.168.1.10', '2001:db8::10', NULL, 'DC-Rack-B1', 'Ubuntu 22.04 LTS', 'online', NULL, 'apikey_srv01_mno345pqr678', '2026-06-24 15:48:47', '2026-06-24 15:48:47'),
(4, 1, 'Workstation PC1', 'pc', '192.168.1.50', '2001:db8::50', NULL, 'Office-Floor-2', 'Windows 11 Pro', 'warning', NULL, 'apikey_pc1_stu901vwx234', '2026-06-24 15:48:47', '2026-06-24 15:48:47'),
(5, 1, 'EVE-NG Lab Node', 'eve-ng', '192.168.1.100', '2001:db8::100', NULL, 'Lab-Server', 'EVE-NG 5.0.1', 'online', '2026-06-25 17:33:09', 'apikey_eve_yza567bcd890', '2026-06-24 15:48:47', '2026-06-25 15:33:09');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `level` enum('info','warning','error','critical','security') DEFAULT 'info',
  `category` varchar(50) DEFAULT 'system',
  `message` text NOT NULL,
  `context` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`context`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `device_id`, `user_id`, `level`, `category`, `message`, `context`, `ip_address`, `created_at`) VALUES
(1, 1, 1, 'info', 'network', 'BGP session established with peer 10.0.0.2', NULL, NULL, '2026-06-24 15:48:48'),
(2, 3, 1, 'warning', 'performance', 'CPU usage exceeded 65% threshold', NULL, NULL, '2026-06-24 15:48:48'),
(3, 3, 1, 'error', 'system', 'Disk I/O errors detected on /dev/sda', NULL, NULL, '2026-06-24 15:48:48'),
(4, 2, 1, 'info', 'network', 'VLAN 100 configuration applied successfully', NULL, NULL, '2026-06-24 15:48:48'),
(5, 1, 1, 'security', 'access', 'Failed SSH login attempt from 203.0.113.5', NULL, NULL, '2026-06-24 15:48:48'),
(6, NULL, 1, 'info', 'auth', 'Admin user logged in from 192.168.1.200', NULL, NULL, '2026-06-24 15:48:48'),
(7, NULL, NULL, 'warning', 'security', 'Failed login for: admin@ipv6pro.local', NULL, '::1', '2026-06-25 10:39:38'),
(8, NULL, NULL, 'warning', 'security', 'Failed login for: admin@ipv6pro.loca', NULL, '::1', '2026-06-25 10:39:53'),
(9, NULL, NULL, 'info', 'auth', 'New user registered: aijoemovement@gmail.com', NULL, '::1', '2026-06-25 10:40:07'),
(10, NULL, 3, 'info', 'auth', 'User logged out', NULL, '::1', '2026-06-25 10:58:57'),
(11, NULL, NULL, 'warning', 'security', 'Failed login for: admin@ipv6pro.local', NULL, '::1', '2026-06-25 10:59:31'),
(12, NULL, 3, 'info', 'auth', 'User logged in', NULL, '::1', '2026-06-25 10:59:42'),
(13, NULL, 3, 'info', 'auth', 'User logged out', NULL, '::1', '2026-06-25 11:07:24'),
(14, NULL, 3, 'info', 'auth', 'User logged in', NULL, '::1', '2026-06-25 11:09:36'),
(15, NULL, 3, 'info', 'auth', 'User logged out', NULL, '::1', '2026-06-25 11:09:47'),
(16, NULL, 3, 'info', 'auth', 'User logged in', NULL, '::1', '2026-06-25 11:09:53'),
(17, NULL, 3, 'info', 'auth', 'User logged out', NULL, '::1', '2026-06-25 11:13:02'),
(18, NULL, 3, 'info', 'auth', 'User logged in', NULL, '::1', '2026-06-25 12:01:41'),
(19, NULL, 3, 'info', 'auth', 'User logged out', NULL, '::1', '2026-06-25 12:03:07'),
(20, NULL, 3, 'info', 'auth', 'User logged in', NULL, '::1', '2026-06-25 12:05:48'),
(21, NULL, NULL, 'warning', 'security', 'Failed login for: admin@ipv6pro.loca', NULL, '::1', '2026-06-25 15:13:56'),
(22, NULL, NULL, 'warning', 'security', 'Failed login for: admin@ipv6pro.local', NULL, '::1', '2026-06-25 15:14:12'),
(23, NULL, 3, 'info', 'auth', 'User logged in', NULL, '::1', '2026-06-25 15:14:43'),
(24, 5, NULL, 'info', 'network', 'Ping response received from EVE-NG Lab Node (2001:db8::100)', NULL, '::1', '2026-06-25 15:23:23'),
(25, NULL, 3, 'info', 'command', 'Command executed: ping 2001:db8::100', NULL, '::1', '2026-06-25 15:23:23'),
(26, 5, NULL, 'info', 'network', 'Ping response received from EVE-NG Lab Node (2001:db8::100)', NULL, '::1', '2026-06-25 15:26:07'),
(27, NULL, 3, 'info', 'command', 'Command executed: ping 2001:db8::100', NULL, '::1', '2026-06-25 15:26:07'),
(28, 5, NULL, 'info', 'network', 'Ping response received from EVE-NG Lab Node (2001:db8::100)', NULL, '::1', '2026-06-25 15:33:09'),
(29, NULL, 3, 'info', 'command', 'Command executed: ping 2001:db8::100', NULL, '::1', '2026-06-25 15:33:09'),
(30, NULL, 3, 'info', 'command', 'Command executed: 2001:db8:10::2, 2001:db8:20::5', NULL, '::1', '2026-06-25 16:00:07'),
(31, NULL, 3, 'info', 'auth', 'User logged out', NULL, '::1', '2026-06-25 16:01:02'),
(32, NULL, NULL, 'warning', 'security', 'Failed login for: admin@ipv6pro.loca', NULL, '::1', '2026-06-25 19:39:35'),
(33, NULL, NULL, 'warning', 'security', 'Failed login for: admin@ipv6pro.local', NULL, '::1', '2026-06-25 19:39:47'),
(34, NULL, 3, 'info', 'auth', 'User logged in', NULL, '::1', '2026-06-25 19:40:06'),
(35, NULL, 3, 'info', 'auth', 'User logged in', NULL, '::1', '2026-06-27 10:13:27');

-- --------------------------------------------------------

--
-- Table structure for table `metrics`
--

CREATE TABLE `metrics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` int(10) UNSIGNED NOT NULL,
  `cpu_usage` decimal(5,2) DEFAULT 0.00,
  `ram_usage` decimal(5,2) DEFAULT 0.00,
  `disk_usage` decimal(5,2) DEFAULT 0.00,
  `network_in` bigint(20) DEFAULT 0,
  `network_out` bigint(20) DEFAULT 0,
  `packet_rate` int(11) DEFAULT 0,
  `temperature` decimal(5,2) DEFAULT NULL,
  `uptime` int(11) DEFAULT 0,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `metrics`
--

INSERT INTO `metrics` (`id`, `device_id`, `cpu_usage`, `ram_usage`, `disk_usage`, `network_in`, `network_out`, `packet_rate`, `temperature`, `uptime`, `recorded_at`) VALUES
(1, 1, 23.50, 41.20, 18.00, 524288, 1048576, 1250, NULL, 864000, '2026-06-24 15:48:48'),
(2, 2, 8.10, 22.40, 12.50, 2097152, 4194304, 8900, NULL, 1728000, '2026-06-24 15:48:48'),
(3, 3, 67.30, 78.90, 45.20, 10485760, 5242880, 15600, NULL, 2592000, '2026-06-24 15:48:48'),
(4, 4, 45.00, 55.00, 62.10, 1048576, 524288, 3200, NULL, 43200, '2026-06-24 15:48:48'),
(5, 5, 0.00, 0.00, 0.00, 0, 0, 0, NULL, 0, '2026-06-24 15:48:48'),
(6, 5, 15.00, 61.00, 40.00, 3845017, 1951009, 3259, NULL, 55403, '2026-06-25 15:23:23'),
(7, 5, 17.00, 47.00, 24.00, 2958765, 1072780, 2715, NULL, 55567, '2026-06-25 15:26:07'),
(8, 5, 33.00, 37.00, 32.00, 202276, 971893, 7549, NULL, 55989, '2026-06-25 15:33:09');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text DEFAULT NULL,
  `last_activity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','operator','viewer') DEFAULT 'operator',
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `avatar`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@ipv6pro.local', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 1, NULL, '2026-06-24 15:48:47', '2026-06-24 15:48:47'),
(2, 'Operator One', 'operator@ipv6pro.local', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operator', NULL, 1, NULL, '2026-06-24 15:48:47', '2026-06-24 15:48:47'),
(3, 'Aijoe Movement', 'aijoemovement@gmail.com', '$2y$12$nw6xCUgXwX9X8CZfSBAwp.oos6n7HEK/TUfJrvdP3aoFo5M9knHAy', 'operator', NULL, 1, '2026-06-27 12:13:27', '2026-06-25 10:40:07', '2026-06-27 10:13:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_device_id` (`device_id`),
  ADD KEY `idx_severity` (`severity`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `commands`
--
ALTER TABLE `commands`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_device_id` (`device_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `api_key` (`api_key`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_ip` (`ip_address`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_device_id` (`device_id`),
  ADD KEY `idx_level` (`level`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `metrics`
--
ALTER TABLE `metrics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_device_id` (`device_id`),
  ADD KEY `idx_recorded_at` (`recorded_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_last_activity` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `commands`
--
ALTER TABLE `commands`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `devices`
--
ALTER TABLE `devices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `metrics`
--
ALTER TABLE `metrics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alerts`
--
ALTER TABLE `alerts`
  ADD CONSTRAINT `alerts_ibfk_1` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `alerts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `commands`
--
ALTER TABLE `commands`
  ADD CONSTRAINT `commands_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `commands_ibfk_2` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `devices`
--
ALTER TABLE `devices`
  ADD CONSTRAINT `devices_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `metrics`
--
ALTER TABLE `metrics`
  ADD CONSTRAINT `metrics_ibfk_1` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
