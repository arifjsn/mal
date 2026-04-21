<?php
namespace Controllers;

use Models\User;

class ProfileController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            
        }
    }

    public function index() {
        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);
        
        $db = \Database::getInstance();
        $client = null;
        if ($user['client_id']) {
            $client = $db->fetch("SELECT * FROM clients WHERE id = :id", ['id' => $user['client_id']]);
        }
        
        $data = [
            'user' => $user,
            'client' => $client,
            'pageTitle' => 'Profil Saya'
        ];
        require __DIR__ . '/../views/layouts/profile/index.php';
    }

    public function edit() {
        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);
        
        $data = [
            'user' => $user,
            'pageTitle' => 'Edit Profil'
        ];
        require __DIR__ . '/../views/layouts/profile/edit.php';
    }

    public function update() {
        $user = new User();
        $db = \Database::getInstance();
        
        // Validate username/email uniqueness (exclude current user)
        $existing = $db->fetch("
            SELECT id FROM users 
            WHERE (username = :username OR email = :email) AND id != :id
        ", [
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'id' => $_SESSION['user_id']
        ]);
        
        if ($existing) {
            $_SESSION['error'] = 'Username atau email sudah digunakan';
            $this->redirect('/profile/edit');
            
        }
        
        $data = [
            'name' => $_POST['name'],
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $user->update($_SESSION['user_id'], $data);
        
        // Update session
        $_SESSION['user_name'] = $data['name'];
        $_SESSION['user_email'] = $data['email'];
        
        $_SESSION['toast_message'] = 'Profil berhasil diupdate!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/profile');
        
    }

    public function changePassword() {
        $data = ['pageTitle' => 'Ganti Kata Sandi'];
        require __DIR__ . '/../views/layouts/profile/change-password.php';
    }

    public function updatePassword() {
        $user = new User();
        $db = \Database::getInstance();
        
        // Get current user
        $currentUser = $db->fetch("SELECT * FROM users WHERE id = :id", ['id' => $_SESSION['user_id']]);
        
        // Verify current password
        if (!password_verify($_POST['current_password'], $currentUser['password'])) {
            $_SESSION['error'] = 'Kata sandi saat ini salah';
            $this->redirect('/profile/change-password');
            
        }
        
        // Validate new password
        if (strlen($_POST['new_password']) < 6) {
            $_SESSION['error'] = 'Kata sandi baru minimal 6 karakter';
            $this->redirect('/profile/change-password');
            
        }
        
        // Validate password confirmation
        if ($_POST['new_password'] !== $_POST['confirm_password']) {
            $_SESSION['error'] = 'Konfirmasi kata sandi tidak cocok';
            $this->redirect('/profile/change-password');
            
        }
        
        // Update password
        $data = [
            'password' => $_POST['new_password'],
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $user->update($_SESSION['user_id'], $data);
        
        $_SESSION['toast_message'] = 'Kata sandi berhasil diubah!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/profile');
        
    }
}
