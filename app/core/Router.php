<?php
/**
 * Router Class
 */
class Router {
    protected $routes = [];

    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }

    public function put($path, $handler) {
        $this->routes['PUT'][$path] = $handler;
    }

    public function delete($path, $handler) {
        $this->routes['DELETE'][$path] = $handler;
    }

    public function dispatch($method, $uri) {
        $path = parse_url($uri, PHP_URL_PATH);
        
        // Remove PHYSICAL_PATH from the beginning of the URI (e.g. /mal)
        $physPath = defined('PHYSICAL_PATH') ? PHYSICAL_PATH : '';
        if ($physPath && strpos($path, $physPath) === 0) {
            $path = substr($path, strlen($physPath));
        }
        
        // Also remove index.php if it exists in the path
        if (strpos($path, '/index.php') === 0) {
            $path = substr($path, 10);
        }
        
        $baseUri = rtrim($path, '/') ?: '/';

        if (isset($this->routes[$method][$baseUri])) {
            $handler = $this->routes[$method][$baseUri];
            $this->callHandler($handler);
            return;
        }

        // Check for dynamic routes
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            // Allow base64-like characters in parameters (alphanumeric + _-=+)
            $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[0-9a-zA-Z_=\-+]+)', $route);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $baseUri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->callHandler($handler, $params);
                return;
            }
        }

        http_response_code(404);
        require __DIR__ . '/../views/errors/404.php';
    }

    protected function callHandler($handler, $params = []) {
        if (is_string($handler)) {
            list($controller, $method) = explode('@', $handler);
            $controllerClass = "Controllers\\{$controller}";

            if (class_exists($controllerClass)) {
                $instance = new $controllerClass();
                // Pass first parameter directly if only one param
                if (count($params) === 1) {
                    $instance->$method(reset($params));
                } else {
                    call_user_func_array([$instance, $method], $params);
                }
                return;
            }
        }

        // Handle closure
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }
    }
}
