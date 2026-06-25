<?php
/**
 * Application Entry Point
 * 
 * This file loads the application and handles incoming requests
 */

// Define path constants
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// Load environment variables
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
}

// Load dotenv if available
if (class_exists('Dotenv\Dotenv')) {
    $dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
    $dotenv->safeLoad();
}

// Helper function to get config values
if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? getenv($key);
        if ($value === false) {
            return $default;
        }
        return match (strtolower($value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'empty', '(empty)' => '',
            'null', '(null)' => null,
            default => $value,
        };
    }
}

// Helper function to get config values
if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        $keys = explode('.', $key);
        $file = array_shift($keys);
        
        $configFile = CONFIG_PATH . '/' . $file . '.php';
        if (!file_exists($configFile)) {
            return $default;
        }
        
        $config = require $configFile;
        
        foreach ($keys as $k) {
            if (!isset($config[$k])) {
                return $default;
            }
            $config = $config[$k];
        }
        
        return $config;
    }
}

// Load configuration
$appConfig = require CONFIG_PATH . '/app.php';

// Set timezone
date_default_timezone_set($appConfig['timezone']);

// Set error reporting based on environment
if (env('APP_DEBUG', false)) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load helper functions
if (file_exists(APP_PATH . '/Helpers/functions.php')) {
    require APP_PATH . '/Helpers/functions.php';
}

// Load routes
$routes = require ROOT_PATH . '/routes/web.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Remove project base path
$basePath = '/dental-clinic/public';

if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Normalize URI
$uri = rtrim($uri, '/');

if ($uri === '') {
    $uri = '/';
}

// Match route
$matched = false;
foreach ($routes as $route => $handler) {
    // Convert route pattern to regex
    $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $route);
    $pattern = '#^' . $pattern . '$#';
    
    if (preg_match($pattern, $uri, $matches)) {
        // Remove first match (full string)
        array_shift($matches);
        
        // Parse handler
        if (is_string($handler)) {
            $parts = explode('@', $handler);
            $controllerName = 'App\\Controllers\\' . $parts[0];
            $methodName = $parts[1] ?? 'index';
            
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                
                if (method_exists($controller, $methodName)) {
                    $matched = true;
                    call_user_func_array([$controller, $methodName], $matches);
                    break;
                }
            }
        }
    }
}

// Handle 404
if (!$matched) {
    http_response_code(404);
    $errorView = APP_PATH . '/Views/errors/404.php';
    if (file_exists($errorView)) {
        require $errorView;
    } else {
        echo '<h1>404 - Page Not Found</h1>';
        echo '<p>The requested URL was not found on this server.</p>';
    }
}
