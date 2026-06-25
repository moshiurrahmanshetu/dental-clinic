<?php
/**
 * Request Helper
 * 
 * Handles HTTP request data
 */

namespace App\Helpers;

class Request
{
    /**
     * Get request method
     *
     * @return string
     */
    public static function method(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    /**
     * Check if request is POST
     *
     * @return bool
     */
    public static function isPost(): bool
    {
        return self::method() === 'POST';
    }

    /**
     * Check if request is GET
     *
     * @return bool
     */
    public static function isGet(): bool
    {
        return self::method() === 'GET';
    }

    /**
     * Check if request is AJAX
     *
     * @return bool
     */
    public static function isAjax(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Get input value
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    public static function input(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return array_merge($_GET, $_POST);
        }

        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    /**
     * Get POST data
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    public static function post(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $_POST;
        }

        return $_POST[$key] ?? $default;
    }

    /**
     * Get GET data
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $_GET;
        }

        return $_GET[$key] ?? $default;
    }

    /**
     * Get file upload
     *
     * @param string $key
     * @return array|null
     */
    public static function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    /**
     * Get request URI
     *
     * @return string
     */
    public static function uri(): string
    {
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    /**
     * Get full URL
     *
     * @return string
     */
    public static function url(): string
    {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $uri = self::uri();
        return $protocol . '://' . $host . $uri;
    }

    /**
     * Get client IP address
     *
     * @return string
     */
    public static function ip(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'];
        
        if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        
        return $ip;
    }

    /**
     * Get user agent
     *
     * @return string
     */
    public static function userAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }

    /**
     * Validate request data
     *
     * @param array $rules
     * @return array
     * @throws \InvalidArgumentException
     */
    public function validate(array $rules): array
    {
        $data = $this->input();
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $ruleArray = explode('|', $rule);
            $value = $data[$field] ?? null;
            
            foreach ($ruleArray as $r) {
                if ($r === 'required' && empty($value)) {
                    $errors[$field][] = "The {$field} field is required.";
                }
                
                if (strpos($r, 'min:') === 0 && strlen($value) < (int) substr($r, 4)) {
                    $errors[$field][] = "The {$field} must be at least " . substr($r, 4) . " characters.";
                }
                
                if (strpos($r, 'max:') === 0 && strlen($value) > (int) substr($r, 4)) {
                    $errors[$field][] = "The {$field} must not exceed " . substr($r, 4) . " characters.";
                }
                
                if ($r === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "The {$field} must be a valid email address.";
                }
                
                if ($r === 'numeric' && !is_numeric($value)) {
                    $errors[$field][] = "The {$field} must be a number.";
                }
                
                if (strpos($r, 'confirmed') === 0) {
                    $confirmField = $r . '_confirmation';
                    if ($value !== ($data[$confirmField] ?? null)) {
                        $errors[$field][] = "The {$field} confirmation does not match.";
                    }
                }
            }
        }
        
        if (!empty($errors)) {
            Session::setFlash('errors', $errors);
            Session::setFlash('old', $data);
            throw new \InvalidArgumentException('Validation failed');
        }
        
        return $data;
    }

    /**
     * Get old input
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    public static function old(?string $key = null, mixed $default = null): mixed
    {
        $old = Session::flash('old');
        
        if ($key === null) {
            return $old;
        }
        
        return $old[$key] ?? $default;
    }
}
