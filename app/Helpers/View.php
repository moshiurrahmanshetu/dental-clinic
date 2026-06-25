<?php
/**
 * View Helper
 * 
 * Handles view rendering
 */

namespace App\Helpers;

class View
{
    /**
     * View data
     *
     * @var array
     */
    private static array $data = [];

    /**
     * Sections for layout
     *
     * @var array
     */
    private static array $sections = [];

    /**
     * Current section being rendered
     *
     * @var string|null
     */
    private static ?string $currentSection = null;

    /**
     * Render a view
     *
     * @param string $view
     * @param array $data
     * @return void
     */
    public static function render(string $view, array $data = []): void
    {
        self::$data = array_merge(self::$data, $data);
        
        $viewPath = APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            self::abort(404, "View not found: {$view}");
        }
        
        extract(self::$data);
        
        require $viewPath;
    }

    /**
     * Extend a layout
     *
     * @param string $layout
     * @return void
     */
    public static function extend(string $layout): void
    {
        $layoutPath = APP_PATH . '/Views/layouts/' . $layout . '.php';
        
        if (!file_exists($layoutPath)) {
            self::abort(404, "Layout not found: {$layout}");
        }
        
        extract(self::$data);
        require $layoutPath;
    }

    /**
     * Start a section
     *
     * @param string $name
     * @return void
     */
    public static function startSection(string $name): void
    {
        self::$currentSection = $name;
        ob_start();
    }

    /**
     * End a section
     *
     * @return void
     */
    public static function endSection(): void
    {
        if (self::$currentSection === null) {
            throw new \RuntimeException('No section started');
        }
        
        self::$sections[self::$currentSection] = ob_get_clean();
        self::$currentSection = null;
    }

    /**
     * Yield a section
     *
     * @param string $name
     * @param string $default
     * @return string
     */
    public static function yield(string $name, string $default = ''): string
    {
        return self::$sections[$name] ?? $default;
    }

    /**
     * Include a partial view
     *
     * @param string $partial
     * @param array $data
     * @return void
     */
    public static function include(string $partial, array $data = []): void
    {
        $partialPath = APP_PATH . '/Views/partials/' . $partial . '.php';
        
        if (!file_exists($partialPath)) {
            self::abort(404, "Partial not found: {$partial}");
        }
        
        $mergedData = array_merge(self::$data, $data);
        extract($mergedData);
        
        require $partialPath;
    }

    /**
     * Escape HTML
     *
     * @param string $value
     * @return string
     */
    public static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Generate asset URL
     *
     * @param string $path
     * @return string
     */
    public static function asset(string $path): string
    {
        return '/public/assets/' . ltrim($path, '/');
    }

    /**
     * Generate URL
     *
     * @param string $path
     * @return string
     */
    public static function url(string $path = ''): string
    {
        $baseUrl = config('app.url', 'http://localhost');
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }

    /**
     * Generate route URL
     *
     * @param string $name
     * @param array $params
     * @return string
     */
    public static function route(string $name, array $params = []): string
    {
        $routes = require CONFIG_PATH . '/routes.php';
        
        if (!isset($routes[$name])) {
            return '#';
        }
        
        $url = $routes[$name];
        
        foreach ($params as $key => $value) {
            $url = str_replace('{' . $key . '}', $value, $url);
        }
        
        return self::url($url);
    }

    /**
     * Check if old input has error
     *
     * @param string $field
     * @return bool
     */
    public static function hasError(string $field): bool
    {
        $errors = Session::flash('errors');
        return isset($errors[$field]);
    }

    /**
     * Get error message for field
     *
     * @param string $field
     * @return string
     */
    public static function error(string $field): string
    {
        $errors = Session::flash('errors');
        return $errors[$field][0] ?? '';
    }

    /**
     * Get old input value
     *
     * @param string $field
     * @param mixed $default
     * @return mixed
     */
    public static function old(string $field, mixed $default = ''): mixed
    {
        return Request::old($field, $default);
    }

    /**
     * Abort with error
     *
     * @param int $code
     * @param string $message
     * @return void
     */
    private static function abort(int $code, string $message = ''): void
    {
        Response::abort($code, $message);
    }
}
