<?php
namespace Controllers;

use Models\Laptop;
use Encryption;

class ShareLinkController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/login');
            
        }
    }

    public function index() {
        $db = \Database::getInstance();

        // Get all laptops with share info
        $laptops = $db->fetchAll("
            SELECT l.*,
                   c.name as client_name,
                   b.name as brand_name,
                   m.name as model_name
            FROM laptops l
            LEFT JOIN clients c ON l.client_id = c.id
            LEFT JOIN brands b ON l.brand_id = b.id
            LEFT JOIN models m ON l.model_id = m.id
            ORDER BY l.created_at DESC
        ");

        $pageTitle = 'Manajemen Share Link';
        require __DIR__ . '/../views/admin/share-links/index.php';
    }

    /**
     * Server-side data for DataTables
     */
    public function data() {
        $db = \Database::getInstance();
        
        // Get parameters
        $draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
        $start = isset($_GET['start']) ? intval($_GET['start']) : 0;
        $length = isset($_GET['length']) ? intval($_GET['length']) : 10;
        
        // Get total count
        $total = $db->fetch("SELECT COUNT(*) as count FROM laptops");
        $totalRecords = $total['count'];
        
        // Get data
        $laptops = $db->fetchAll("
            SELECT l.id, l.client_id, l.share_enabled, l.share_token,
                   c.name as client_name,
                   b.name as brand_name,
                   m.name as model_name,
                   l.serial_number
            FROM laptops l
            LEFT JOIN clients c ON l.client_id = c.id
            LEFT JOIN brands b ON l.brand_id = b.id
            LEFT JOIN models m ON l.model_id = m.id
            ORDER BY l.created_at DESC
            LIMIT $start, $length
        ");
        
        // Format data
        $data = [];
        $no = $start + 1;
        foreach ($laptops as $laptop) {
            $shareUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/public/laptops/' . ($laptop['share_token'] ?? '');
            
            $data[] = [
                'no' => $no++,
                'client_name' => htmlspecialchars($laptop['client_name'] ?? '-'),
                'brand_name' => htmlspecialchars($laptop['brand_name'] ?? '-'),
                'model_name' => htmlspecialchars($laptop['model_name'] ?? '-'),
                'serial_number' => htmlspecialchars($laptop['serial_number'] ?? '-'),
                'status' => $laptop['share_enabled'] ? 
                    '<span class="badge badge-success">Aktif</span>' : 
                    '<span class="badge badge-secondary">Nonaktif</span>',
                'share_link' => $laptop['share_enabled'] && $laptop['share_token'] ? 
                    '<div class="input-group input-group-sm" style="max-width: 250px;">
                        <input type="text" class="form-control" value="' . htmlspecialchars($shareUrl ?? '') . '" id="share-url-' . $laptop['id'] . '" readonly>
                        <div class="input-group-append">
                            <button class="btn btn-outline-primary" onclick="copyShareUrl(' . $laptop['id'] . ')">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>' : '<span class="text-muted small">Link nonaktif</span>',
                'actions' => '
                    <div class="btn-group btn-group-sm">
                        <a href="' . (defined('BASE_PATH') ? BASE_PATH : '') . '/admin/share-links/toggle/' . $laptop['id'] . '" class="btn btn-' . ($laptop['share_enabled'] ? 'warning' : 'success') . ' toggle-share-link" data-id="' . $laptop['id'] . '" title="' . ($laptop['share_enabled'] ? 'Nonaktifkan' : 'Aktifkan') . '">
                            <i class="fas fa-toggle-' . ($laptop['share_enabled'] ? 'on' : 'off') . '"></i>
                        </a>
                        <a href="' . (defined('BASE_PATH') ? BASE_PATH : '') . '/admin/share-links/reset/' . $laptop['id'] . '" class="btn btn-secondary" title="Reset Link" onclick="return confirm(\'Reset share link? Link lama tidak akan bisa dipakai lagi.\')">
                            <i class="fas fa-sync"></i>
                        </a>
                        <a href="' . htmlspecialchars($shareUrl ?? '') . '" class="btn btn-info" target="_blank" title="Lihat" ' . (!$laptop['share_enabled'] ? 'onclick="return false;" style="opacity: 0.5;"' : '') . '>
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                '
            ];
        }
        
        $this->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }

    public function toggle($id) {
        $db = \Database::getInstance();

        $laptop = $db->fetch("SELECT share_enabled, share_token FROM laptops WHERE id = ?", [$id]);

        if ($laptop) {
            $newStatus = $laptop['share_enabled'] ? 0 : 1;
            
            // Generate token if activating and no token exists
            $updateData = ['share_enabled' => $newStatus];
            if ($newStatus === 1 && empty($laptop['share_token'])) {
                // Generate new token
                $updateData['share_token'] = $this->generateShareToken($id);
            }
            
            $db->update('laptops', $updateData, 'id = :id', ['id' => $id]);

            // Check if request is AJAX
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                // Return JSON for AJAX
                $this->json([
                    'success' => true,
                    'message' => 'Share link berhasil ' . ($newStatus ? 'diaktifkan' : 'dinonaktifkan'),
                    'status' => $newStatus
                ]);
                exit;
            }

            // Regular redirect
            $_SESSION['toast_message'] = 'Share link berhasil ' . ($newStatus ? 'diaktifkan' : 'dinonaktifkan');
            $_SESSION['toast_type'] = 'success';
        } else {
            // Check if request is AJAX
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                $this->json(['success' => false, 'message' => 'Laptop tidak ditemukan']);
                exit;
            }
            
            $_SESSION['toast_message'] = 'Laptop tidak ditemukan';
            $_SESSION['toast_type'] = 'error';
        }

        // Redirect back to referer or index
        $referer = $_SERVER['HTTP_REFERER'] ?? '/admin/share-links';
        header('Location: ' . $referer);
        exit;
    }

    public function reset($id) {
        $db = \Database::getInstance();

        // Generate new share token
        $newToken = $this->generateShareToken($id);

        // Update token AND enable share link
        $db->update('laptops', [
            'share_token' => $newToken,
            'share_enabled' => 1
        ], 'id = :id', ['id' => $id]);

        $_SESSION['toast_message'] = 'Share link berhasil direset dan diaktifkan';
        $_SESSION['toast_type'] = 'success';

        $referer = $_SERVER['HTTP_REFERER'] ?? '/mal/admin/share-links';
        header('Location: ' . $referer);
        exit;
    }

    private function generateShareToken($laptopId) {
        // Use Encryption class for consistent token generation
        return \Encryption::generateToken($laptopId);
    }

    public function validateToken($token) {
        try {
            // Decode token
            $token = str_replace(['-', '_'], ['+', '/'], $token);
            $decoded = base64_decode($token);
            
            if (!$decoded) {
                return false;
            }
            
            $parts = explode('_', $decoded);
            
            if (count($parts) !== 3 || $parts[0] !== 'laptop') {
                return false;
            }
            
            $laptopId = (int)$parts[1];
            $providedHash = $parts[2];
            
            // Verify hash
            $secret = 'mal_share_secret_key_2026';
            $expectedHash = md5($laptopId . $secret);
            
            if ($providedHash !== $expectedHash) {
                return false;
            }
            
            // Check laptop exists and share enabled
            $db = \Database::getInstance();
            $laptop = $db->fetch("SELECT * FROM laptops WHERE id = :id AND share_enabled = 1", ['id' => $laptopId]);
            
            return $laptop ? $laptop : false;
        } catch (Exception $e) {
            return false;
        }
    }
}
