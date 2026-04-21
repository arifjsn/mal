<?php
/**
 * Database Configuration Template
 * Auto-detect environment (Laragon Localhost or cPanel Production)
 * 
 * Copy this file to database.php and update the credentials below.
 */

// Auto-detect environment
$isLocalhost = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', 'localhost']) 
    || empty($_SERVER['HTTP_HOST']) 
    || strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
    || strpos($_SERVER['SERVER_NAME'], 'laragon') !== false;

// cPanel Configuration - UPDATE THESE VALUES
$cpanelConfig = [
    'host' => 'localhost',
    'port' => '3306',
    'database' => 'your_cpanel_username_dbname',
    'username' => 'your_cpanel_username_dbuser',
    'password' => 'your_strong_password_here',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
];

// Laragon Localhost Configuration
$localhostConfig = [
    'host' => 'localhost',
    'port' => '3306',
    'database' => 'mal_db',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
];

// Use appropriate configuration based on environment
$config = $isLocalhost ? $localhostConfig : $cpanelConfig;

return [
    'host' => $config['host'],
    'port' => $config['port'],
    'database' => $config['database'],
    'username' => $config['username'],
    'password' => $config['password'],
    'charset' => $config['charset'],
    'collation' => $config['collation'],
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
    // Environment info (for debugging)
    'environment' => $isLocalhost ? 'local' : 'production',
];
