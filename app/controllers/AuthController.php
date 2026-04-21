<?php
namespace Controllers;

class AuthController extends Controller {
    public function showLogin() {
        // Force check remember me cookie to restore session
        $this->auth()->check();

        if ($this->auth()->check()) {
            if ($this->auth()->isAdmin()) {
                $this->redirect('/admin/dashboard');
            } else {
                $this->redirect('/user/dashboard');
            }
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']) ? true : false;

        if (empty($username) || empty($password)) {
            $_SESSION['toast_message'] = 'Username dan password wajib diisi';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/login');
        }

        if ($this->auth()->login($username, $password, $remember)) {
            if ($this->auth()->isAdmin()) {
                $this->redirect('/admin/dashboard');
            } else {
                $this->redirect('/user/dashboard');
            }
        } else {
            $_SESSION['toast_message'] = 'Username atau password salah';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/login');
        }
    }

    public function logout() {
        $this->auth()->logout();
        $this->redirect('/login');
    }
}
