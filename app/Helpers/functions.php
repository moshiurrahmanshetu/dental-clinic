<?php
/**
 * Global Helper Functions
 * 
 * These functions are available globally throughout the application
 */

use App\Helpers\Auth;
use App\Helpers\Session;
use App\Helpers\View;
use App\Helpers\Request;
use App\Helpers\Response;

if (!function_exists('env')) {
    /**
     * Get environment variable
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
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

if (!function_exists('config')) {
    /**
     * Get configuration value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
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

if (!function_exists('asset')) {
    /**
     * Generate asset URL
     *
     * @param string $path
     * @return string
     */
    function asset(string $path): string
    {
        return '/public/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    /**
     * Generate application URL
     *
     * @param string $path
     * @return string
     */
    function url(string $path = ''): string
    {
        $baseUrl = config('app.url', 'http://localhost');
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('route')) {
    /**
     * Generate route URL
     *
     * @param string $name
     * @param array $params
     * @return string
     */
    function route(string $name, array $params = []): string
    {
        $routes = require ROOT_PATH . '/routes/web.php';
        
        if (!isset($routes[$name])) {
            return '#';
        }
        
        $url = $routes[$name];
        
        foreach ($params as $key => $value) {
            $url = str_replace('{' . $key . '}', $value, $url);
        }
        
        return url($url);
    }
}

if (!function_exists('old')) {
    /**
     * Get old input value
     *
     * @param string $field
     * @param mixed $default
     * @return mixed
     */
    function old(string $field, mixed $default = ''): mixed
    {
        return Request::old($field, $default);
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate CSRF token field
     *
     * @return string
     */
    function csrf_field(): string
    {
        $token = Session::get('csrf_token', bin2hex(random_bytes(32)));
        Session::set('csrf_token', $token);
        
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get CSRF token
     *
     * @return string
     */
    function csrf_token(): string
    {
        return Session::get('csrf_token', '');
    }
}

if (!function_exists('auth')) {
    /**
     * Get authenticated user
     *
     * @return mixed
     */
    function auth(): mixed
    {
        return Auth::user();
    }
}

if (!function_exists('auth_check')) {
    /**
     * Check if user is authenticated
     *
     * @return bool
     */
    function auth_check(): bool
    {
        return Auth::check();
    }
}

if (!function_exists('auth_id')) {
    /**
     * Get authenticated user ID
     *
     * @return int|null
     */
    function auth_id(): ?int
    {
        return Auth::id();
    }
}

if (!function_exists('flash')) {
    /**
     * Get flash message
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function flash(string $key, mixed $default = null): mixed
    {
        return Session::flash($key);
    }
}

if (!function_exists('session')) {
    /**
     * Get session value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function session(string $key, mixed $default = null): mixed
    {
        return Session::get($key, $default);
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML
     *
     * @param string $value
     * @return string
     */
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('format_date')) {
    /**
     * Format date
     *
     * @param string $date
     * @param string $format
     * @return string
     */
    function format_date(string $date, string $format = 'M d, Y'): string
    {
        return date($format, strtotime($date));
    }
}

if (!function_exists('format_datetime')) {
    /**
     * Format date and time
     *
     * @param string $datetime
     * @param string $format
     * @return string
     */
    function format_datetime(string $datetime, string $format = 'M d, Y h:i A'): string
    {
        return date($format, strtotime($datetime));
    }
}

if (!function_exists('format_currency')) {
    /**
     * Format currency
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
    function format_currency(float $amount, string $currency = 'USD'): string
    {
        return $currency . ' ' . number_format($amount, 2);
    }
}

if (!function_exists('format_phone')) {
    /**
     * Format phone number
     *
     * @param string $phone
     * @return string
     */
    function format_phone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (strlen($phone) === 10) {
            return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6);
        }
        
        return $phone;
    }
}

if (!function_exists('now')) {
    /**
     * Get current date/time
     *
     * @return string
     */
    function now(): string
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('today')) {
    /**
     * Get current date
     *
     * @return string
     */
    function today(): string
    {
        return date('Y-m-d');
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect to URL
     *
     * @param string $url
     * @return void
     */
    function redirect(string $url): void
    {
        Response::redirect($url);
    }
}

if (!function_exists('back')) {
    /**
     * Redirect back
     *
     * @return void
     */
    function back(): void
    {
        Response::back();
    }
}

if (!function_exists('abort')) {
    /**
     * Abort request
     *
     * @param int $code
     * @param string $message
     * @return void
     */
    function abort(int $code, string $message = ''): void
    {
        Response::abort($code, $message);
    }
}

if (!function_exists('dd')) {
    /**
     * Dump and die
     *
     * @param mixed ...$vars
     * @return void
     */
    function dd(...$vars): void
    {
        foreach ($vars as $var) {
            echo '<pre>';
            var_dump($var);
            echo '</pre>';
        }
        die(1);
    }
}

if (!function_exists('dump')) {
    /**
     * Dump variable
     *
     * @param mixed ...$vars
     * @return void
     */
    function dump(...$vars): void
    {
        foreach ($vars as $var) {
            echo '<pre>';
            var_dump($var);
            echo '</pre>';
        }
    }
}

if (!function_exists('str_limit')) {
    /**
     * Limit string length
     *
     * @param string $string
     * @param int $limit
     * @param string $end
     * @return string
     */
    function str_limit(string $string, int $limit = 100, string $end = '...'): string
    {
        if (strlen($string) <= $limit) {
            return $string;
        }
        return substr($string, 0, $limit) . $end;
    }
}

if (!function_exists('str_slug')) {
    /**
     * Generate URL friendly slug
     *
     * @param string $string
     * @return string
     */
    function str_slug(string $string): string
    {
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9]+/', '-', $string);
        $string = trim($string, '-');
        return $string;
    }
}

if (!function_exists('startSection')) {
    /**
     * Start a view section
     *
     * @param string $name
     * @return void
     */
    function startSection(string $name): void
    {
        \App\Helpers\View::startSection($name);
    }
}

if (!function_exists('endSection')) {
    /**
     * End a view section
     *
     * @return void
     */
    function endSection(): void
    {
        \App\Helpers\View::endSection();
    }
}

if (!function_exists('yieldSection')) {
    /**
     * Yield a view section
     *
     * @param string $name
     * @param string $default
     * @return string
     */
    function yieldSection(string $name, string $default = ''): string
    {
        return \App\Helpers\View::yield($name, $default);
    }
}
