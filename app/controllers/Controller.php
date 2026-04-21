<?php
namespace Controllers;

class Controller {
    protected function view($view, $data = []) {
        extract($data);
        require __DIR__ . '/../views/' . str_replace('.', '/', $view) . '.php';
    }

    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($url) {
        $base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
        if (strpos($url, '/') !== 0) {
            $url = '/' . $url;
        }
        header("Location: " . $base . $url, true, 302);
        exit;
    }

    protected function back() {
        $referer = $_SERVER['HTTP_REFERER'] ?? (defined('BASE_URL') ? BASE_URL : '/mal');
        header("Location: {$referer}", true, 302);
        exit;
    }

    protected function auth() {
        return new \Auth();
    }
}
