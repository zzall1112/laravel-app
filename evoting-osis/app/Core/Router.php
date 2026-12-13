<?php

class Router
{
    private $routes = array();

    public function get($uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post($uri, $action)
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];

        // Ambil route dari parameter URL jika tersedia
        if (isset($_GET['route']) && $_GET['route'] !== '') {
            $uri = $_GET['route'];
        } else {
            $uri = parse_url(
                $_SERVER['REQUEST_URI'],
                PHP_URL_PATH
            );

            // Hilangkan prefix /public jika ada
            if (strpos($uri, '/public') === 0) {
                $uri = substr($uri, strlen('/public'));
            }

            // Jika URL berakhir dengan index.php, arahkan ke beranda
            if ($uri === '/index.php' || $uri === 'index.php') {
                $uri = '/';
            }
        }

        // Normalisasi URL
        $uri = '/' . trim($uri, '/');

        if ($uri === '//') {
            $uri = '/';
        }

        // Periksa apakah route terdaftar
        if (!isset($this->routes[$method][$uri])) {
            http_response_code(404);
            echo '404 - Halaman tidak ditemukan: ' .
                htmlspecialchars($uri, ENT_QUOTES, 'UTF-8');
            return;
        }

        // Pisahkan nama controller dan method
        $action = $this->routes[$method][$uri];
        $parts = explode('@', $action);

        if (count($parts) !== 2) {
            http_response_code(500);
            echo 'Format route tidak valid.';
            return;
        }

        $controllerName = $parts[0];
        $methodName = $parts[1];

        // Periksa file controller
        $controllerFile = __DIR__ . '/../Controllers/' .
            $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(500);
            echo 'Controller tidak ditemukan: ' .
                htmlspecialchars($controllerName, ENT_QUOTES, 'UTF-8');
            return;
        }

        require_once $controllerFile;

        // Periksa class controller
        if (!class_exists($controllerName)) {
            http_response_code(500);
            echo 'Class tidak ditemukan: ' .
                htmlspecialchars($controllerName, ENT_QUOTES, 'UTF-8');
            return;
        }

        $controller = new $controllerName();

        // Periksa method controller
        if (!method_exists($controller, $methodName)) {
            http_response_code(500);
            echo 'Method tidak ditemukan: ' .
                htmlspecialchars($methodName, ENT_QUOTES, 'UTF-8');
            return;
        }

        // Jalankan controller
        $controller->$methodName();
    }
}