<?php
namespace Controllers;

use Models\User;
use Models\Client;

class UserManagementController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/login');
            
        }
    }

    public function index() {
        $user = new User();
        $db = \Database::getInstance();
        
        // Get users with client info
        $users = $db->fetchAll("
            SELECT u.*, c.name as client_name
            FROM users u
            LEFT JOIN clients c ON u.client_id = c.id
            ORDER BY u.created_at DESC
        ");
        
        $data = [
            'users' => $users,
            'pageTitle' => 'Manajemen Pengguna'
        ];
        require __DIR__ . '/../views/admin/users/index.php';
    }

    public function create() {
        $clients = (new Client())->all();
        $pageTitle = 'Tambah Pengguna';
        
        require __DIR__ . '/../views/admin/users/create.php';
    }

    public function store() {
        $user = new User();
        $db = \Database::getInstance();
        
        // Validate username/email uniqueness
        $existing = $db->fetch("
            SELECT id FROM users 
            WHERE username = :username OR email = :email
        ", [
            'username' => $_POST['username'],
            'email' => $_POST['email']
        ]);
        
        if ($existing) {
            $_SESSION['error'] = 'Username atau email sudah digunakan';
            $this->redirect('/admin/users/create');
            
        }
        
        $data = [
            'name' => $_POST['name'],
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'password' => $_POST['password'],
            'role' => $_POST['role'],
            'client_id' => !empty($_POST['client_id']) ? $_POST['client_id'] : null,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $user->create($data);
        $_SESSION['toast_message'] = 'Pengguna berhasil ditambahkan!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/users');
        
    }

    public function edit($id) {
        $userModel = new User();
        $user = $userModel->find($id);
        
        if (!$user) {
            $_SESSION['toast_message'] = 'Pengguna tidak ditemukan';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/admin/users');
            
        }
        
        $clients = (new Client())->all();
        $pageTitle = 'Edit Pengguna';
        
        require __DIR__ . '/../views/admin/users/edit.php';
    }

    public function update($id) {
        $user = new User();
        $db = \Database::getInstance();
        
        // Validate username/email uniqueness (exclude current user)
        $existing = $db->fetch("
            SELECT id FROM users 
            WHERE (username = :username OR email = :email) AND id != :id
        ", [
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'id' => $id
        ]);
        
        if ($existing) {
            $_SESSION['error'] = 'Username atau email sudah digunakan';
            $this->redirect('/admin/users/' . $id . '/edit');
            
        }
        
        $data = [
            'name' => $_POST['name'],
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'role' => $_POST['role'],
            'client_id' => !empty($_POST['client_id']) ? $_POST['client_id'] : null,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Only update password if provided
        if (!empty($_POST['password'])) {
            $data['password'] = $_POST['password'];
        }
        
        $user->update($id, $data);
        $_SESSION['toast_message'] = 'Pengguna berhasil diupdate!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/users');
        
    }

    public function delete($id) {
        $user = new User();
        $user->delete($id);
        
        $_SESSION['toast_message'] = 'Pengguna berhasil dihapus!';
        $_SESSION['toast_type'] = 'success';
        $this->json(['success' => true]);
    }
}
