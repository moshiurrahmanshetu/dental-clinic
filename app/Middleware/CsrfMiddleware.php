<?php
/**
 * CSRF Protection Middleware
 * 
 * Implements Cross-Site Request Forgery protection following OWASP standards
 */

namespace App\Middleware;

use App\Services\SecurityService;

class CsrfMiddleware extends Middleware
{
    /**
     * Handle incoming request
     *
     * @param callable $next
     * @return mixed
     */
    public function handle(callable $next)
    {
        // Skip CSRF check for GET requests
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            return $next();
        }

        // Skip CSRF check for API routes
        if (str_starts_with($_SERVER['REQUEST_URI'], '/api/')) {
            return $next();
        }

        // Get CSRF token from request
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

        // Validate CSRF token
        if (!SecurityService::validateCsrfToken($token)) {
            $this->abort(403, 'CSRF token validation failed. Please refresh the page and try again.');
        }

        return $next();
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
