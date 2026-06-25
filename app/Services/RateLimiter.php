<?php
/**
 * Rate Limiter Service
 * 
 * Implements rate limiting following OWASP standards
 */

namespace App\Services;

class RateLimiter extends Service
{
    /**
     * Check if rate limit is exceeded
     *
     * @param string $identifier
     * @param int $maxAttempts
     * @param int $decayMinutes
     * @return bool
     */
    public static function isExceeded(string $identifier, int $maxAttempts = 5, int $decayMinutes = 15): bool
    {
        $attempts = self::getAttempts($identifier, $decayMinutes);
        return $attempts >= $maxAttempts;
    }

    /**
     * Get number of attempts
     *
     * @param string $identifier
     * @param int $decayMinutes
     * @return int
     */
    public static function getAttempts(string $identifier, int $decayMinutes = 15): int
    {
        $key = self::getKey($identifier);
        $attempts = self::getFromStore($key);
        
        if ($attempts === null) {
            return 0;
        }
        
        // Check if attempts have expired
        if (isset($attempts['first_attempt_at'])) {
            $elapsed = (time() - $attempts['first_attempt_at']) / 60;
            if ($elapsed > $decayMinutes) {
                self::clear($identifier);
                return 0;
            }
        }
        
        return $attempts['count'] ?? 0;
    }

    /**
     * Increment attempt count
     *
     * @param string $identifier
     * @return int
     */
    public static function increment(string $identifier): int
    {
        $key = self::getKey($identifier);
        $attempts = self::getFromStore($key);
        
        if ($attempts === null) {
            $attempts = [
                'count' => 1,
                'first_attempt_at' => time()
            ];
        } else {
            $attempts['count']++;
        }
        
        self::saveToStore($key, $attempts);
        
        return $attempts['count'];
    }

    /**
     * Clear attempts
     *
     * @param string $identifier
     * @return void
     */
    public static function clear(string $identifier): void
    {
        $key = self::getKey($identifier);
        self::deleteFromStore($key);
    }

    /**
     * Get remaining attempts
     *
     * @param string $identifier
     * @param int $maxAttempts
     * @param int $decayMinutes
     * @return int
     */
    public static function remaining(string $identifier, int $maxAttempts = 5, int $decayMinutes = 15): int
    {
        $attempts = self::getAttempts($identifier, $decayMinutes);
        return max(0, $maxAttempts - $attempts);
    }

    /**
     * Get available in (seconds)
     *
     * @param string $identifier
     * @param int $decayMinutes
     * @return int
     */
    public static function availableIn(string $identifier, int $decayMinutes = 15): int
    {
        $key = self::getKey($identifier);
        $attempts = self::getFromStore($key);
        
        if ($attempts === null || !isset($attempts['first_attempt_at'])) {
            return 0;
        }
        
        $elapsed = time() - $attempts['first_attempt_at'];
        $decaySeconds = $decayMinutes * 60;
        
        return max(0, $decaySeconds - $elapsed);
    }

    /**
     * Get storage key
     *
     * @param string $identifier
     * @return string
     */
    private static function getKey(string $identifier): string
    {
        return 'rate_limit:' . $identifier;
    }

    /**
     * Get from storage (session-based for simplicity)
     *
     * @param string $key
     * @return array|null
     */
    private static function getFromStore(string $key): ?array
    {
        return $_SESSION[$key] ?? null;
    }

    /**
     * Save to storage
     *
     * @param string $key
     * @param array $data
     * @return void
     */
    private static function saveToStore(string $key, array $data): void
    {
        $_SESSION[$key] = $data;
    }

    /**
     * Delete from storage
     *
     * @param string $key
     * @return void
     */
    private static function deleteFromStore(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Check login rate limit
     *
     * @param string $email
     * @return array
     */
    public static function checkLoginLimit(string $email): array
    {
        $identifier = 'login:' . $email;
        $maxAttempts = 5;
        $decayMinutes = 15;
        
        return [
            'exceeded' => self::isExceeded($identifier, $maxAttempts, $decayMinutes),
            'attempts' => self::getAttempts($identifier, $decayMinutes),
            'remaining' => self::remaining($identifier, $maxAttempts, $decayMinutes),
            'available_in' => self::availableIn($identifier, $decayMinutes)
        ];
    }

    /**
     * Record login attempt
     *
     * @param string $email
     * @return void
     */
    public static function recordLoginAttempt(string $email): void
    {
        $identifier = 'login:' . $email;
        self::increment($identifier);
    }

    /**
     * Clear login attempts on successful login
     *
     * @param string $email
     * @return void
     */
    public static function clearLoginAttempts(string $email): void
    {
        $identifier = 'login:' . $email;
        self::clear($identifier);
    }

    /**
     * Check API rate limit
     *
     * @param string $apiKey
     * @param int $maxRequests
     * @param int $decayMinutes
     * @return array
     */
    public static function checkApiLimit(string $apiKey, int $maxRequests = 100, int $decayMinutes = 60): array
    {
        $identifier = 'api:' . $apiKey;
        
        return [
            'exceeded' => self::isExceeded($identifier, $maxRequests, $decayMinutes),
            'attempts' => self::getAttempts($identifier, $decayMinutes),
            'remaining' => self::remaining($identifier, $maxRequests, $decayMinutes),
            'available_in' => self::availableIn($identifier, $decayMinutes)
        ];
    }

    /**
     * Record API request
     *
     * @param string $apiKey
     * @return void
     */
    public static function recordApiRequest(string $apiKey): void
    {
        $identifier = 'api:' . $apiKey;
        self::increment($identifier);
    }

    /**
     * Check password reset rate limit
     *
     * @param string $email
     * @return array
     */
    public static function checkPasswordResetLimit(string $email): array
    {
        $identifier = 'password_reset:' . $email;
        $maxAttempts = 3;
        $decayMinutes = 60;
        
        return [
            'exceeded' => self::isExceeded($identifier, $maxAttempts, $decayMinutes),
            'attempts' => self::getAttempts($identifier, $decayMinutes),
            'remaining' => self::remaining($identifier, $maxAttempts, $decayMinutes),
            'available_in' => self::availableIn($identifier, $decayMinutes)
        ];
    }

    /**
     * Record password reset attempt
     *
     * @param string $email
     * @return void
     */
    public static function recordPasswordResetAttempt(string $email): void
    {
        $identifier = 'password_reset:' . $email;
        self::increment($identifier);
    }
}
