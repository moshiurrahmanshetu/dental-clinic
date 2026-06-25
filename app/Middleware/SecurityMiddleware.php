<?php
/**
 * Security Middleware
 * 
 * Implements comprehensive request validation and security checks
 */

namespace App\Middleware;

use App\Services\SecurityService;
use App\Services\RateLimiter;
use App\Services\AuditService;

class SecurityMiddleware extends Middleware
{
    /**
     * Handle incoming request
     *
     * @param callable $next
     * @return mixed
     */
    public function handle(callable $next)
    {
        // Set security headers
        SecurityService::setSecurityHeaders();

        // Validate request method
        $this->validateRequestMethod();

        // Check for suspicious activity
        $this->checkSuspiciousActivity();

        // Validate request size
        $this->validateRequestSize();

        // Sanitize input
        $this->sanitizeInput();

        // Check rate limiting for API routes
        if (str_starts_with($_SERVER['REQUEST_URI'], '/api/')) {
            $this->checkApiRateLimit();
        }

        return $next();
    }

    /**
     * Validate request method
     *
     * @return void
     */
    private function validateRequestMethod(): void
    {
        $allowedMethods = ['GET', 'POST', 'PUT', 'DELETE', 'PATCH', 'OPTIONS', 'HEAD'];
        
        if (!in_array($_SERVER['REQUEST_METHOD'], $allowedMethods)) {
            $this->abort(405, 'Method Not Allowed');
        }
    }

    /**
     * Check for suspicious activity
     *
     * @return void
     */
    private function checkSuspiciousActivity(): void
    {
        $ip = SecurityService::getClientIp();
        
        // Check if IP is blacklisted
        if (SecurityService::isSuspiciousIp($ip)) {
            $auditService = new AuditService();
            $auditService->logSuspiciousActivity('Blacklisted IP access attempt', [
                'ip' => $ip,
                'uri' => $_SERVER['REQUEST_URI']
            ]);
            $this->abort(403, 'Access denied');
        }

        // Check for common attack patterns in URI
        $uri = $_SERVER['REQUEST_URI'];
        $attackPatterns = [
            '/\.\./',
            '/<script/i',
            '/javascript:/i',
            '/eval\(/i',
            '/union\s+select/i',
            '/exec\(/i'
        ];
        
        foreach ($attackPatterns as $pattern) {
            if (preg_match($pattern, $uri)) {
                $auditService = new AuditService();
                $auditService->logSuspiciousActivity('Attack pattern detected in URI', [
                    'ip' => $ip,
                    'uri' => $uri,
                    'pattern' => $pattern
                ]);
                $this->abort(400, 'Bad Request');
            }
        }
    }

    /**
     * Validate request size
     *
     * @return void
     */
    private function validateRequestSize(): void
    {
        $maxSize = 10 * 1024 * 1024; // 10MB
        
        if (isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > $maxSize) {
            $this->abort(413, 'Payload Too Large');
        }
    }

    /**
     * Sanitize input
     *
     * @return void
     */
    private function sanitizeInput(): void
    {
        // Sanitize GET parameters
        if (!empty($_GET)) {
            $_GET = SecurityService::sanitizeInputs($_GET);
        }

        // Sanitize POST data
        if (!empty($_POST)) {
            $_POST = SecurityService::sanitizeInputs($_POST);
        }

        // Sanitize REQUEST data
        if (!empty($_REQUEST)) {
            $_REQUEST = SecurityService::sanitizeInputs($_REQUEST);
        }

        // Sanitize COOKIE data
        if (!empty($_COOKIE)) {
            $_COOKIE = SecurityService::sanitizeInputs($_COOKIE);
        }
    }

    /**
     * Check API rate limit
     *
     * @return void
     */
    private function checkApiRateLimit(): void
    {
        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? 'anonymous';
        
        $limitCheck = RateLimiter::checkApiLimit($apiKey);
        
        if ($limitCheck['exceeded']) {
            header('X-RateLimit-Limit: 100');
            header('X-RateLimit-Remaining: 0');
            header('X-RateLimit-Reset: ' . (time() + $limitCheck['available_in']));
            header('Retry-After: ' . $limitCheck['available_in']);
            
            $this->abort(429, 'Too Many Requests');
        }
        
        // Record API request
        RateLimiter::recordApiRequest($apiKey);
        
        // Set rate limit headers
        header('X-RateLimit-Limit: 100');
        header('X-RateLimit-Remaining: ' . $limitCheck['remaining']);
        header('X-RateLimit-Reset: ' . (time() + $limitCheck['available_in']));
    }

    /**
     * Abort request with error
     *
     * @param int $code
     * @param string $message
     * @return void
     */
    private function abort(int $code, string $message): void
    {
        http_response_code($code);
        
        if (SecurityService::isAjax()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => $message,
                'code' => $code
            ]);
        } else {
            echo "<h1>Error $code</h1>";
            echo "<p>$message</p>";
        }
        
        exit;
    }
}
