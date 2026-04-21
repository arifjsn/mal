<?php
/**
 * Authentication Helper Class
 */
class Auth {
    public function login($username, $password, $remember = false) {
        $db = Database::getInstance();

        // Cek apakah input adalah email atau username
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            // Login dengan email
            $user = $db->fetch("SELECT * FROM users WHERE email = :username", ['username' => $username]);
        } else {
            // Login dengan username (kolom username atau name)
            $user = $db->fetch("SELECT * FROM users WHERE username = :username OR name = :username2", [
                'username' => $username,
                'username2' => $username
            ]);
        }

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            // Remember Me functionality (unlimited)
            if ($remember) {
                // Simple cookie: just store user_id encrypted
                $cookieValue = base64_encode('user:' . $user['id'] . ':' . $user['role']);
                
                // Set cookie for 100 years (practically unlimited)
                $expiry = time() + (100 * 365 * 24 * 60 * 60);
                $path = defined('BASE_PATH') ? (BASE_PATH ?: '/') : '/mal';
                setcookie('remember_me', $cookieValue, $expiry, $path, '', false, true);
                
                // Debug: Log cookie set
                error_log("Remember me cookie set for user: " . $user['id']);
            }
            
            return true;
        }
        return false;
    }

    public function logout() {
        session_unset();
        session_destroy();
        
        // Clear remember me cookie
        if (isset($_COOKIE['remember_me'])) {
            $path = defined('BASE_PATH') ? (BASE_PATH ?: '/') : '/mal';
            setcookie('remember_me', '', time() - 3600, $path, '', false, true);
        }
        
        session_start();
    }

    public function check() {
        // Check session first
        if (isset($_SESSION['user_id'])) {
            return true;
        }
        
        // Check remember me cookie
        if (isset($_COOKIE['remember_me'])) {
            if ($this->checkRememberMe()) {
                return true;
            }
            // If checkRememberMe fails, clear the invalid cookie
            $this->clearRememberMe();
        }
        
        return false;
    }
    
    private function checkRememberMe() {
        if (!isset($_COOKIE['remember_me'])) {
            return false;
        }
        
        try {
            // Decode simple cookie format
            $cookieData = base64_decode($_COOKIE['remember_me']);
            if ($cookieData === false) {
                return false;
            }
            $parts = explode(':', $cookieData);
            
            if (count($parts) !== 3 || $parts[0] !== 'user') {
                return false;
            }
            
            $userId = (int)$parts[1];
            $userRole = $parts[2];
            
            if ($userId <= 0) {
                return false;
            }
            
            // Get user data from database to verify
            $db = Database::getInstance();
            $user = $db->fetch("SELECT * FROM users WHERE id = :id", ['id' => $userId]);
            
            if (!$user) {
                return false;
            }
            
            // Restore ALL session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            error_log("Remember me restored for user: " . $user['id']);
            return true;
        } catch (Exception $e) {
            error_log("Remember me error: " . $e->getMessage());
            return false;
        }
    }
    
    private function clearRememberMe() {
        if (isset($_COOKIE['remember_me'])) {
            $path = defined('BASE_PATH') ? (BASE_PATH ?: '/') : '/mal';
            setcookie('remember_me', '', time() - 3600, $path, '', false, true);
        }
    }

    public function user() {
        if (!$this->check()) {
            return null;
        }

        $db = Database::getInstance();
        return $db->fetch("SELECT * FROM users WHERE id = :id", ['id' => $_SESSION['user_id']]);
    }

    public function isAdmin() {
        return $this->check() && $_SESSION['user_role'] === 'admin';
    }

    public function isUser() {
        return $this->check() && $_SESSION['user_role'] === 'user';
    }

    public function id() {
        return $_SESSION['user_id'] ?? null;
    }
    
    public function getRole() {
        // Ensure session is loaded from cookie if needed
        $this->check();
        return $_SESSION['user_role'] ?? null;
    }
}
