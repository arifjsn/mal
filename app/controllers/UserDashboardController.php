<?php
namespace Controllers;

use Models\Laptop;
use Models\User;

class UserDashboardController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
            $this->redirect('/login');
            
        }
    }

    public function index() {
        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);

        // Get client_id from user record
        $clientId = $user['client_id'] ?? 0;

        $laptop = new Laptop();
        $laptops = $laptop->getByClient($clientId);
        $totalLaptops = count($laptops);

        // Get monthly laptop data for chart (last 12 months)
        $monthlyData = $laptop->getMonthlyData($clientId, 12);
        
        // Debug: Log monthly data
        error_log('Monthly Data for client ' . $clientId . ': ' . json_encode($monthlyData));

        $pageTitle = 'Beranda';

        require __DIR__ . '/../views/user/beranda.php';
    }

    public function laptops() {
        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);
        $clientId = $user['client_id'] ?? 0;

        $laptop = new Laptop();
        $laptops = $laptop->getByClient($clientId);
        $totalLaptops = count($laptops);

        $pageTitle = 'Laptop Saya';

        require __DIR__ . '/../views/user/laptops.php';
    }

    public function show($id) {
        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);
        $clientId = $user['client_id'] ?? 0;
        
        $laptopModel = new Laptop();
        $laptop = $laptopModel->find($id);
        
        // Verify laptop belongs to this user's client
        if (!$laptop || $laptop['client_id'] != $clientId) {
            $_SESSION['toast_message'] = 'Laptop tidak ditemukan';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/user/dashboard');
            
        }
        
        $db = \Database::getInstance();
        $brand = $db->fetch("SELECT name FROM brands WHERE id = ?", [$laptop['brand_id']]);
        $model = $db->fetch("SELECT name FROM models WHERE id = ?", [$laptop['model_id']]);
        $officeType = $db->fetch("SELECT name FROM office_types WHERE id = ?", [$laptop['office_type_id']]);
        $technician = $db->fetch("SELECT name FROM technicians WHERE id = ?", [$laptop['technician_id']]);
        
        $pageTitle = 'Detail Laptop';
        
        require __DIR__ . '/../views/user/laptop-detail.php';
    }

    public function print($id) {
        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);
        $clientId = $user['client_id'] ?? 0;
        
        $laptopModel = new Laptop();
        $laptop = $laptopModel->find($id);
        
        // Verify laptop belongs to this user's client
        if (!$laptop || $laptop['client_id'] != $clientId) {
            die('Laptop tidak ditemukan');
        }
        
        $db = \Database::getInstance();
        $brand = $db->fetch("SELECT name FROM brands WHERE id = ?", [$laptop['brand_id']]);
        $model = $db->fetch("SELECT name FROM models WHERE id = ?", [$laptop['model_id']]);
        $officeType = $db->fetch("SELECT name FROM office_types WHERE id = ?", [$laptop['office_type_id']]);
        $technician = $db->fetch("SELECT name FROM technicians WHERE id = ?", [$laptop['technician_id']]);
        
        header("Content-Type: application/msword");
        header("Content-Disposition: attachment; filename=\"Laptop_" . preg_replace('/[^A-Za-z0-9]/', '_', $laptop['serial_number']) . ".doc\"");
        
        $html = '<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12pt; }
        h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f8f9fa; width: 30%; }
        .section { margin-top: 30px; }
        @page { size: A4; margin: 2cm; }
    </style>
</head>
<body>
    <h2>📋 Detail Laptop</h2>
    
    <div class="section">
        <h3>📊 Informasi Umum</h3>
        <table>
            <tr><th>Tanggal Input</th><td>' . date('d M Y', strtotime($laptop['input_date'])) . '</td></tr>
            <tr><th>Merk</th><td>' . htmlspecialchars($brand['name'] ?? '-') . '</td></tr>
            <tr><th>Model</th><td>' . htmlspecialchars($model['name'] ?? '-') . '</td></tr>
            <tr><th>Nomor Seri</th><td><code>' . htmlspecialchars($laptop['serial_number'] ?? '-') . '</code></td></tr>
        </table>
    </div>
    
    <div class="section">
        <h3>📧 Informasi Akun</h3>
        <table>
            <tr><th>Email</th><td>' . htmlspecialchars($laptop['email'] ?? '-') . '</td></tr>
            <tr><th>Password</th><td>' . htmlspecialchars($laptop['password'] ?? '-') . '</td></tr>
            <tr><th>PIN</th><td>' . htmlspecialchars($laptop['pin'] ?? '-') . '</td></tr>
            <tr><th>Email Verifikasi</th><td>' . htmlspecialchars($laptop['email_verification'] ?? '-') . '</td></tr>
        </table>
    </div>
    
    <div class="section">
        <h3>🪪 Lisensi</h3>
        <table>
            <tr><th>Lisensi Windows</th><td>' . htmlspecialchars($laptop['windows_license'] ?? '-') . ' (' . htmlspecialchars($laptop['windows_license_type'] ?? '-') . ')</td></tr>
            <tr><th>Lisensi Office</th><td>' . htmlspecialchars($laptop['office_license'] ?? '-') . ' (' . htmlspecialchars($officeType['name'] ?? '-') . ')</td></tr>
        </table>
    </div>
    
    <div class="section">
        <h3>🔧 Teknisi</h3>
        <table>
            <tr><th>Nama</th><td>' . htmlspecialchars($technician['name'] ?? '-') . '</td></tr>
        </table>
    </div>
    
    ' . (!empty($laptop['notes']) ? '
    <div class="section">
        <h3>📝 Catatan</h3>
        <p>' . nl2br(htmlspecialchars($laptop['notes'] ?? '')) . '</p>
    </div>
    ' : '') . '
    
    <p style="margin-top: 40px; font-size: 10pt; color: #999;">
        Dicetak pada: ' . date('d/m/Y H:i:s') . ' | MAL
    </p>
</body>
</html>';
        
        echo $html;
        exit;
    }
}
