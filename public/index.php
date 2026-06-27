<?php
// ============================================
// BOOTSTRAP — PUBLIC ENTRY POINT
// ============================================

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/config/config.php';

// Autoloader
spl_autoload_register(function (string $class): void {
    $map = [
        'App\\Core\\'        => BASE_PATH . '/app/core/',
        'App\\Controllers\\' => BASE_PATH . '/app/controllers/',
        'App\\Models\\'      => BASE_PATH . '/app/models/',
    ];
    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (file_exists($file)) require $file;
            return;
        }
    }
});

// Session
session_name(SESSION_NAME);
session_start([
    'cookie_lifetime' => SESSION_LIFETIME,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

// Router
$router = new \App\Core\Router();
require BASE_PATH . '/routes/web.php';
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
