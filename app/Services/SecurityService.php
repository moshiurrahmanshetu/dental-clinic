<?php
/**
 * Security Service
 * 
 * Centralized security operations following OWASP standards
 */

namespace App\Services;

class SecurityService extends Service
{
    /**
     * Generate secure random token
     *
     * @param int $length
     * @return string
     */
    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length / 2));
    }

    /**
     * Generate CSRF token
     *
     * @return string
     */
    public static function generateCsrfToken(): string
    {
        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = self::generateToken(32);
            $_SESSION['_csrf_token_time'] = time();
        }
        return $_SESSION['_csrf_token'];
    }

    /**
     * Validate CSRF token
     *
     * @param string $token
     * @return bool
     */
    public static function validateCsrfToken(string $token): bool
    {
        if (!isset($_SESSION['_csrf_token']) || !isset($_SESSION['_csrf_token_time'])) {
            return false;
        }

        // Token expires after 1 hour
        if (time() - $_SESSION['_csrf_token_time'] > 3600) {
            unset($_SESSION['_csrf_token']);
            unset($_SESSION['_csrf_token_time']);
            return false;
        }

        return hash_equals($_SESSION['_csrf_token'], $token);
    }

    /**
     * Sanitize input for XSS prevention
     *
     * @param string $input
     * @return string
     */
    public static function sanitizeInput(string $input): string
    {
        return htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Sanitize array of inputs
     *
     * @param array $inputs
     * @return array
     */
    public static function sanitizeInputs(array $inputs): array
    {
        $sanitized = [];
        foreach ($inputs as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = self::sanitizeInputs($value);
            } else {
                $sanitized[$key] = self::sanitizeInput($value);
            }
        }
        return $sanitized;
    }

    /**
     * Validate password strength
     *
     * @param string $password
     * @return array
     */
    public static function validatePasswordStrength(string $password): array
    {
        $errors = [];
        
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long';
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter';
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter';
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number';
        }
        
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Password must contain at least one special character';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Check if password is in common passwords list
     *
     * @param string $password
     * @return bool
     */
    public static function isCommonPassword(string $password): bool
    {
        $commonPasswords = [
            'password', '123456', '12345678', 'qwerty', 'abc123',
            'monkey', 'letmein', 'dragon', '111111', 'baseball',
            'iloveyou', 'trustno1', 'sunshine', 'master', 'hello',
            'football', 'princess', 'admin', 'welcome', 'login'
        ];
        
        return in_array(strtolower($password), $commonPasswords);
    }

    /**
     * Validate email format
     *
     * @param string $email
     * @return bool
     */
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate URL format
     *
     * @param string $url
     * @return bool
     */
    public static function validateUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate IP address
     *
     * @param string $ip
     * @return bool
     */
    public static function validateIp(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }

    /**
     * Get client IP address
     *
     * @return string
     */
    public static function getClientIp(): string
    {
        $ip = '';
        
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        
        // Validate IP
        if (self::validateIp($ip)) {
            return $ip;
        }
        
        return '0.0.0.0';
    }

    /**
     * Get user agent
     *
     * @return string
     */
    public static function getUserAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    }

    /**
     * Check for suspicious activity
     *
     * @param string $ip
     * @return bool
     */
    public static function isSuspiciousIp(string $ip): bool
    {
        // Check against blacklist
        $blacklist = self::getIpBlacklist();
        return in_array($ip, $blacklist);
    }

    /**
     * Get IP blacklist
     *
     * @return array
     */
    private static function getIpBlacklist(): array
    {
        // This could be loaded from database or file
        return [];
    }

    /**
     * Add IP to blacklist
     *
     * @param string $ip
     * @return bool
     */
    public static function addToBlacklist(string $ip): bool
    {
        // Implementation would add to database or file
        return true;
    }

    /**
     * Remove IP from blacklist
     *
     * @param string $ip
     * @return bool
     */
    public static function removeFromBlacklist(string $ip): bool
    {
        // Implementation would remove from database or file
        return true;
    }

    /**
     * Encrypt sensitive data
     *
     * @param string $data
     * @return string
     */
    public static function encrypt(string $data): string
    {
        $key = self::getEncryptionKey();
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt sensitive data
     *
     * @param string $data
     * @return string|false
     */
    public static function decrypt(string $data)
    {
        $key = self::getEncryptionKey();
        $data = base64_decode($data);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
    }

    /**
     * Get encryption key
     *
     * @return string
     */
    private static function getEncryptionKey(): string
    {
        $key = env('APP_KEY');
        if (strlen($key) < 32) {
            $key = hash('sha256', $key, true);
        }
        return substr($key, 0, 32);
    }

    /**
     * Generate secure hash
     *
     * @param string $data
     * @return string
     */
    public static function hash(string $data): string
    {
        return hash_hmac('sha256', $data, self::getEncryptionKey());
    }

    /**
     * Verify hash
     *
     * @param string $data
     * @param string $hash
     * @return bool
     */
    public static function verifyHash(string $data, string $hash): bool
    {
        return hash_equals($hash, self::hash($data));
    }

    /**
     * Check if request is AJAX
     *
     * @return bool
     */
    public static function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Check if request is secure (HTTPS)
     *
     * @return bool
     */
    public static function isSecure(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
               (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    }

    /**
     * Force HTTPS redirect
     *
     * @return void
     */
    public static function forceHttps(): void
    {
        if (!self::isSecure()) {
            $url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            header('Location: ' . $url);
            exit;
        }
    }

    /**
     * Set security headers
     *
     * @return void
     */
    public static function setSecurityHeaders(): void
    {
        // Prevent clickjacking
        header('X-Frame-Options: SAMEORIGIN');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // Enable XSS protection
        header('X-XSS-Protection: 1; mode=block');
        
        // Strict transport security (only if HTTPS)
        if (self::isSecure()) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
        
        // Content security policy
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:;");
        
        // Referrer policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Permissions policy
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }

    /**
     * Validate file upload
     *
     * @param array $file
     * @param array $allowedTypes
     * @param int $maxSize
     * @return array
     */
    public static function validateFileUpload(array $file, array $allowedTypes, int $maxSize = 10485760): array
    {
        $errors = [];
        
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = self::getUploadErrorMessage($file['error']);
            return ['valid' => false, 'errors' => $errors];
        }
        
        // Check file size
        if ($file['size'] > $maxSize) {
            $errors[] = 'File size exceeds maximum limit of ' . self::formatBytes($maxSize);
        }
        
        // Check file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            $errors[] = 'File type not allowed. Allowed types: ' . implode(', ', $allowedTypes);
        }
        
        // Check for double extensions
        $filename = basename($file['name']);
        if (preg_match('/\.[^.]+\.[^.]+$/', $filename)) {
            $errors[] = 'File cannot have double extensions';
        }
        
        // Check for executable files
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $dangerousExtensions = ['php', 'php5', 'php7', 'phtml', 'exe', 'sh', 'bat', 'cmd', 'js'];
        if (in_array($extension, $dangerousExtensions)) {
            $errors[] = 'Executable files are not allowed';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Get upload error message
     *
     * @param int $errorCode
     * @return string
     */
    private static function getUploadErrorMessage(int $errorCode): string
    {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
            UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive in the HTML form',
            UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload'
        ];
        
        return $errors[$errorCode] ?? 'Unknown upload error';
    }

    /**
     * Format bytes to human readable
     *
     * @param int $bytes
     * @return string
     */
    private static function formatBytes(int $bytes): string
    {
        if ($bytes === 0) return '0 Bytes';
        
        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));
        
        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }

    /**
     * Sanitize filename
     *
     * @param string $filename
     * @return string
     */
    public static function sanitizeFilename(string $filename): string
    {
        // Remove path information
        $filename = basename($filename);
        
        // Remove dangerous characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        
        // Remove multiple consecutive dots
        $filename = preg_replace('/\.+/', '.', $filename);
        
        // Limit length
        if (strlen($filename) > 255) {
            $filename = substr($filename, 0, 255);
        }
        
        return $filename;
    }

    /**
     * Generate secure filename
     *
     * @param string $originalName
     * @return string
     */
    public static function generateSecureFilename(string $originalName): string
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $basename = pathinfo($originalName, PATHINFO_FILENAME);
        $sanitized = self::sanitizeFilename($basename);
        $random = self::generateToken(8);
        
        return $sanitized . '_' . $random . '.' . $extension;
    }
}
