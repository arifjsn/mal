<?php
namespace Controllers;

use Models\Laptop;

class BackupController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/login');
            
        }
    }

    public function index() {
        $backupDir = __DIR__ . '/../../database/backups';
        $backups = [];
        
        if (is_dir($backupDir)) {
            $files = scandir($backupDir);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                    $filePath = $backupDir . '/' . $file;
                    $backups[] = [
                        'filename' => $file,
                        'size' => filesize($filePath),
                        'created' => filemtime($filePath),
                        'path' => $filePath
                    ];
                }
            }
            // Sort by date (newest first)
            usort($backups, function($a, $b) {
                return $b['created'] - $a['created'];
            });
        }
        
        $pageTitle = 'Backup & Restore Database';
        require __DIR__ . '/../views/admin/backup/index.php';
    }

    public function create() {
        $backupDir = __DIR__ . '/../../database/backups';
        
        // Create backup directory if not exists
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        // Generate filename with timestamp
        $filename = 'mal_backup_' . date('Y-m-d_His') . '.sql';
        $filePath = $backupDir . '/' . $filename;
        
        // Database config
        $host = 'localhost';
        $dbname = 'mal_db';
        $username = 'root';
        $password = '';
        
        // Run mysqldump
        $command = sprintf(
            '"C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe" --user=%s --password=%s --host=%s %s > %s',
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($host),
            escapeshellarg($dbname),
            escapeshellarg($filePath)
        );
        
        exec($command, $output, $returnCode);
        
        if ($returnCode === 0 && file_exists($filePath)) {
            $_SESSION['toast_message'] = 'Backup berhasil dibuat: ' . $filename;
            $_SESSION['toast_type'] = 'success';
        } else {
            $_SESSION['toast_message'] = 'Backup gagal! Pastikan path mysqldump benar.';
            $_SESSION['toast_type'] = 'error';
        }
        
        $this->redirect('/admin/backup');
        
    }

    public function restore() {
        $filename = $_GET['file'] ?? '';
        
        if (empty($filename)) {
            $_SESSION['toast_message'] = 'Filename tidak ditemukan!';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/admin/backup');
            
        }
        
        $backupDir = __DIR__ . '/../../database/backups';
        $filePath = $backupDir . '/' . basename($filename);

        // Security check
        if (!file_exists($filePath) || pathinfo($filePath, PATHINFO_EXTENSION) !== 'sql') {
            $_SESSION['toast_message'] = 'File backup tidak ditemukan!';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/admin/backup');
            
        }

        // Database config
        $host = 'localhost';
        $dbname = 'mal_db';
        $username = 'root';
        $password = '';

        // Run mysql import
        $command = sprintf(
            '"C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe" --user=%s --password=%s --host=%s %s < %s',
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($host),
            escapeshellarg($dbname),
            escapeshellarg($filePath)
        );

        exec($command, $output, $returnCode);

        if ($returnCode === 0) {
            $_SESSION['toast_message'] = 'Restore berhasil dari: ' . $filename;
            $_SESSION['toast_type'] = 'success';
        } else {
            $_SESSION['toast_message'] = 'Restore gagal!';
            $_SESSION['toast_type'] = 'error';
        }

        $this->redirect('/admin/backup');
        
    }

    public function delete() {
        $filename = $_GET['file'] ?? '';
        
        if (empty($filename)) {
            $_SESSION['toast_message'] = 'Filename tidak ditemukan!';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/admin/backup');
            
        }
        
        $backupDir = __DIR__ . '/../../database/backups';
        $filePath = $backupDir . '/' . basename($filename);

        // Security check
        if (!file_exists($filePath) || pathinfo($filePath, PATHINFO_EXTENSION) !== 'sql') {
            $_SESSION['toast_message'] = 'File backup tidak ditemukan!';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/admin/backup');
            
        }

        if (unlink($filePath)) {
            $_SESSION['toast_message'] = 'Backup dihapus: ' . $filename;
            $_SESSION['toast_type'] = 'success';
        } else {
            $_SESSION['toast_message'] = 'Gagal menghapus backup!';
            $_SESSION['toast_type'] = 'error';
        }

        $this->redirect('/admin/backup');
        
    }

    public function download($filename) {
        $backupDir = __DIR__ . '/../../database/backups';
        $filePath = $backupDir . '/' . basename($filename);
        
        // Security check
        if (!file_exists($filePath) || pathinfo($filePath, PATHINFO_EXTENSION) !== 'sql') {
            $_SESSION['toast_message'] = 'File backup tidak ditemukan!';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/admin/backup');
            
        }
        
        // Download
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}
