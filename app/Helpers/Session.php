<?php
/**
 * Session Helper
 * 
 * Handles session management
 */

namespace App\Helpers;

class Session
{
    /**
     * Start session with security configuration
     *
     * @return void
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Set secure session configuration following OWASP standards
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            ini_set('session.cookie_samesite', 'Strict');
            ini_set('session.use_strict_mode', 1);
            ini_set('session.gc_maxlifetime', 3600); // 1 hour
            ini_set('session.cookie_lifetime', 3600); // 1 hour
            
            session_start();
            
            // Regenerate session ID on first start
            if (!isset($_SESSION['_session_started'])) {
                self::regenerate();
                $_SESSION['_session_started'] = true;
                $_SESSION['_session_ip'] = self::getClientIp();
                $_SESSION['_session_user_agent'] = self::getUserAgent();
                $_SESSION['_session_last_activity'] = time();
            }
            
            // Validate session integrity
            self::validateSession();
        }
    }

    /**
     * Validate session integrity
     *
     * @return void
     */
    private static function validateSession(): void
    {
        // Check session timeout (1 hour)
        if (isset($_SESSION['_session_last_activity'])) {
            if (time() - $_SESSION['_session_last_activity'] > 3600) {
                self::destroy();
                return;
            }
            $_SESSION['_session_last_activity'] = time();
        }
        
        // Check IP address (optional, can be disabled for mobile users)
        if (isset($_SESSION['_session_ip'])) {
            if ($_SESSION['_session_ip'] !== self::getClientIp()) {
                self::destroy();
                return;
            }
        }
        
        // Check user agent
        if (isset($_SESSION['_session_user_agent'])) {
            if ($_SESSION['_session_user_agent'] !== self::getUserAgent()) {
                self::destroy();
                return;
            }
        }
    }

    /**
     * Get client IP
     *
     * @return string
     */
    private static function getClientIp(): string
    {
        $ip = '';
        
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        
        return $ip ?: '0.0.0.0';
    }

    /**
     * Get user agent
     *
     * @return string
     */
    private static function getUserAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    }

    /**
     * Check if session has key
     *
     * @param string $key
     * @return bool
     */
    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Get session value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Set session value
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function set(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Remove session value
     *
     * @param string $key
     * @return void
     */
    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    /**
     * Get flash message and remove it
     *
     * @param string $key
     * @return mixed
     */
    public static function flash(string $key): mixed
    {
        self::start();
        $value = $_SESSION[$key] ?? null;
        unset($_SESSION[$key]);
        return $value;
    }

    /**
     * Set flash message
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function setFlash(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Regenerate session ID
     *
     * @return void
     */
    public static function regenerate(): void
    {
        self::start();
        session_regenerate_id(true);
    }

    /**
     * Destroy session
     *
     * @return void
     */
    public static function destroy(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    /**
     * Get all session data
     *
     * @return array
     */
    public static function all(): array
    {
        self::start();
        return $_SESSION;
    }
}
