<?php
namespace Controllers;

use Models\Laptop;

class PublicController extends Controller {
    public function index() {
        // Redirect to login for public users
        $this->redirect('/login');
        
    }

    public function show($token) {
        // Debug: Log incoming request
        error_log('=== Public Share Link Request ===');
        error_log('Token: ' . $token);
        error_log('Full URL: ' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        
        // Validate token directly (without using ShareLinkController which has auth check)
        $laptop = $this->validateShareToken($token);

        if (!$laptop) {
            error_log('Token validation FAILED');
            $_SESSION['error'] = 'Link tidak valid atau sudah dinonaktifkan';
            require __DIR__ . '/../views/public/expired.php';
            exit;
        }
        
        error_log('Token validation SUCCESS - Laptop ID: ' . $laptop['id']);

        $db = \Database::getInstance();

        // Get ALL related data (including sensitive info)
        $client = $db->fetch("SELECT * FROM clients WHERE id = ?", [$laptop['client_id']]);
        $brand = $db->fetch("SELECT name FROM brands WHERE id = ?", [$laptop['brand_id']]);
        $model = $db->fetch("SELECT name FROM models WHERE id = ?", [$laptop['model_id']]);
        $officeType = $db->fetch("SELECT name FROM office_types WHERE id = ?", [$laptop['office_type_id']]);
        $technician = $db->fetch("SELECT * FROM technicians WHERE id = ?", [$laptop['technician_id']]);

        $data = [
            'laptop' => $laptop,
            'client' => $client,
            'brand' => $brand,
            'model' => $model,
            'officeType' => $officeType,
            'technician' => $technician,
            'pageTitle' => 'Detail Laptop - ' . htmlspecialchars($client['name'] ?? 'Client')
        ];

        require __DIR__ . '/../views/public/laptop-detail.php';
    }
    
    private function validateShareToken($token) {
        try {
            // Use Encryption class to validate token
            $laptopId = \Encryption::validateToken($token);
            
            // Debug: Log token validation
            error_log('Token: ' . $token);
            error_log('Laptop ID from token: ' . $laptopId);

            if (!$laptopId) {
                error_log('Token validation failed - invalid token');
                return false;
            }

            // Check laptop exists and share enabled
            $db = \Database::getInstance();
            $laptop = $db->fetch("SELECT * FROM laptops WHERE id = :id AND share_enabled = 1", ['id' => $laptopId]);
            
            // Debug: Log laptop check
            if (!$laptop) {
                $checkLaptop = $db->fetch("SELECT id, share_enabled FROM laptops WHERE id = :id", ['id' => $laptopId]);
                error_log('Laptop check: ' . json_encode($checkLaptop));
                if ($checkLaptop && !$checkLaptop['share_enabled']) {
                    error_log('Share link is disabled for laptop ' . $laptopId);
                } else if (!$checkLaptop) {
                    error_log('Laptop not found: ' . $laptopId);
                }
            }

            return $laptop ? $laptop : false;
        } catch (Exception $e) {
            error_log('Token validation error: ' . $e->getMessage());
            return false;
        }
    }
}
