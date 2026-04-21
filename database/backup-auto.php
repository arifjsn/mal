<?php
/**
 * Automatic Database Backup Script
 * Run this script daily at 12:00 AM via Windows Task Scheduler
 * 
 * Command for Task Scheduler:
 * schtasks /Create /TN "MAL Database Backup" /TR "php C:\laragon\www\mal\database\backup-auto.php" /SC DAILY /ST 00:00
 */

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Database config
$host = 'localhost';
$dbname = 'mal_db';
$username = 'root';
$password = '';

// Backup directory
$backupDir = __DIR__ . '/backups';

// Create backup directory if not exists
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// Generate filename with timestamp
$filename = 'mal_backup_auto_' . date('Y-m-d_His') . '.sql';
$filePath = $backupDir . '/' . $filename;

// Log file
$logFile = $backupDir . '/backup-log.txt';

// Log function
function logMessage($message, $logFile) {
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[{$timestamp}] {$message}\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

logMessage("Starting automatic backup...", $logFile);

// Run mysqldump
$mysqldumpPath = 'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe';

if (!file_exists($mysqldumpPath)) {
    logMessage("ERROR: mysqldump not found at {$mysqldumpPath}", $logFile);
    die("mysqldump not found\n");
}

$command = sprintf(
    '"%s" --user=%s --password=%s --host=%s %s > %s',
    $mysqldumpPath,
    $username,
    $password,
    $host,
    $dbname,
    escapeshellarg($filePath)
);

exec($command, $output, $returnCode);

if ($returnCode === 0 && file_exists($filePath)) {
    $fileSize = filesize($filePath);
    logMessage("SUCCESS: Backup created - {$filename} (" . number_format($fileSize / 1024, 2) . " KB)", $logFile);
    
    // Delete old backups (keep last 30 days)
    $files = scandir($backupDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
            $filePath = $backupDir . '/' . $file;
            $fileTime = filemtime($filePath);
            $daysOld = (time() - $fileTime) / (60 * 60 * 24);
            
            if ($daysOld > 30) {
                unlink($filePath);
                logMessage("Deleted old backup: {$file}", $logFile);
            }
        }
    }
    
    echo "Backup successful: {$filename}\n";
} else {
    logMessage("ERROR: Backup failed with return code {$returnCode}", $logFile);
    echo "Backup failed\n";
}

logMessage("Backup process completed.", $logFile);
