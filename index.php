<?php
// Aktifkan error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Set BASE_URL secara dinamis
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$script_path = dirname($_SERVER['SCRIPT_NAME']);
$base_url = $protocol . $host . $script_path;
$base_url = rtrim($base_url, '/') . '/';
define('BASE_URL', $base_url);

// Debug: Tampilkan BASE_URL
// echo "BASE_URL: " . BASE_URL;

// Simple Autoloader
spl_autoload_register(function($class_name) {
    $directories = ['controllers/', 'models/', 'config/'];
    foreach ($directories as $directory) {
        $file = __DIR__ . '/' . $directory . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Get URL
$url = isset($_GET['url']) ? $_GET['url'] : 'home';
$url = rtrim($url, '/');
$url_parts = explode('/', $url);

// Determine controller and method
$controller_name = 'HomeController';
$method_name = 'index';
$params = [];

if (!empty($url_parts[0])) {
    $controller_name = ucfirst($url_parts[0]) . 'Controller';
}

if (!empty($url_parts[1])) {
    $method_name = $url_parts[1];
}

if (count($url_parts) > 2) {
    $params = array_slice($url_parts, 2);
}

// Load controller
$controller_file = __DIR__ . '/controllers/' . $controller_name . '.php';

if (file_exists($controller_file)) {
    require_once $controller_file;
    
    if (class_exists($controller_name)) {
        $controller = new $controller_name();
        
        if (method_exists($controller, $method_name)) {
            call_user_func_array([$controller, $method_name], $params);
        } else {
            // Method not found
            http_response_code(404);
            echo "Error: Method '$method_name' not found in $controller_name";
        }
    } else {
        // Class not found
        http_response_code(404);
        echo "Error: Class '$controller_name' not found";
    }
} else {
    // Controller file not found
    require_once __DIR__ . '/controllers/HomeController.php';
    $controller = new HomeController();
    $controller->index();
}
?>