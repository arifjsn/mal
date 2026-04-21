<?php
/**
 * MAL - Manajemen Aktivasi Laptop
 * PHP Native MVC Framework
 */

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Define Base URL for redirects and assets
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// More robust base path detection
$scriptName = $_SERVER['SCRIPT_NAME']; // should be /mal/index.php
$requestUri = $_SERVER['REQUEST_URI'];

// Calculate base path from script name (physical location)
$physPath = str_replace('\\', '/', dirname($scriptName));
if ($physPath === '/') {
    $physPath = '';
}
define('PHYSICAL_PATH', $physPath);

// Base path for links/browser (empty if using domain mal.jsn.local)
$basePath = $physPath;
if ($host === 'mal.jsn.local') {
    $basePath = '';
}
define('BASE_PATH', $basePath);
define('BASE_URL', $protocol . '://' . $host . $basePath);

// Start Session (hanya sekali di entry point)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load Core classes manually (no namespace)
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';

// Auto-check remember me cookie on every request
// This restores session from cookie if user has remember me cookie
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    $auth = new Auth();
    $auth->check();
}

// Flash messages - capture before clearing
$flash_message = $_SESSION['toast_message'] ?? null;
$flash_type = $_SESSION['toast_type'] ?? 'success';

// Clear flash messages immediately (one-time use)
unset($_SESSION['toast_message']);
unset($_SESSION['toast_type']);

// Autoloader
spl_autoload_register(function ($class) {
    // Core classes (no namespace, di app/core/)
    $coreFile = __DIR__ . '/app/core/' . $class . '.php';
    if (file_exists($coreFile)) {
        require_once $coreFile;
        return;
    }
    
    // Namespaced classes
    $paths = [
        'Controllers\\' => __DIR__ . '/app/controllers/',
        'Models\\' => __DIR__ . '/app/models/',
        'Middleware\\' => __DIR__ . '/app/middleware/',
    ];
    
    foreach ($paths as $namespace => $path) {
        if (strpos($class, $namespace) === 0) {
            $className = str_replace($namespace, '', $class);
            $file = $path . $className . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
});

// Get Router
$router = require __DIR__ . '/app/routes.php';

// Dispatch Request
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$router->dispatch($method, $uri);
