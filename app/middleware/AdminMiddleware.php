<?php
namespace Middleware;

class Admin {
    public function handle() {
        // Force check remember me cookie to restore session
        $auth = new \Auth();
        $auth->check();
        
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            $url = (defined('BASE_URL') ? rtrim(BASE_URL, '/') : '') . '/login';
            header("Location: {$url}");
            exit;
        }
    }
}
