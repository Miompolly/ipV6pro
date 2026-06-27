<?php
// ============================================
// APPLICATION CONFIGURATION
// ============================================

define('APP_NAME', 'IPv6Pro');
define('APP_VERSION', '2.0.0');
define('APP_URL', 'http://localhost/ipV6pro/public');
define('APP_BASE', '/ipV6pro');
define('APP_ROOT', dirname(__DIR__));

// Database
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'ipv6pro');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Session
define('SESSION_NAME', 'ipv6pro_session');
define('SESSION_LIFETIME', 7200);

// Security
define('CSRF_TOKEN_NAME', '_csrf_token');
define('BCRYPT_COST', 12);
define('DISCOVERY_TOKEN', 'ipv6pro_eve_discover_2024');

// Real-time refresh interval (ms)
define('REFRESH_INTERVAL', 2000);

// Timezone
date_default_timezone_set('UTC');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
