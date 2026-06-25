<?php
/**
 * Authentication Helper
 * 
 * Handles user authentication and authorization with enhanced security
 */

namespace App\Helpers;

use App\Models\User;
use App\Services\RateLimiter;
use App\Services\SecurityService;
use App\Services\AuditService;

class Auth
{
    /**
     * Check if user is authenticated
     *
     * @return bool
     */
    public static function check(): bool
    {
        return Session::has('user_id');
    }

    /**
     * Get authenticated user
     *
     * @return User|null
     */
    public static function user(): ?User
    {
        if (!self::check()) {
            return null;
        }

        $userId = Session::get('user_id');
        return User::find($userId);
    }

    /**
     * Get authenticated user ID
     *
     * @return int|null
     */
    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    /**
     * Attempt to authenticate user with rate limiting
     *
     * @param string $username
     * @param string $password
     * @return array
     */
    public static function attempt(string $username, string $password): array
    {
        // Check rate limiting
        $limitCheck = RateLimiter::checkLoginLimit($username);
        
        if ($limitCheck['exceeded']) {
            $auditService = new AuditService();
            $auditService->logFailedLogin($username, 'Rate limit exceeded');
            
            return [
                'success' => false,
                'message' => 'Too many login attempts. Please try again in ' . ceil($limitCheck['available_in'] / 60) . ' minutes.',
                'remaining_time' => $limitCheck['available_in']
            ];
        }

        $user = User::first(['username' => $username]);

        if (!$user) {
            RateLimiter::recordLoginAttempt($username);
            
            return [
                'success' => false,
                'message' => 'Invalid credentials',
                'attempts_remaining' => $limitCheck['remaining'] - 1
            ];
        }

        if ($user->status === 'locked') {
            return [
                'success' => false,
                'message' => 'Account is locked. Please contact administrator.'
            ];
        }

        if (!self::verifyPassword($password, $user->password_hash)) {
            RateLimiter::recordLoginAttempt($username);
            
            $auditService = new AuditService();
            $auditService->logFailedLogin($username, 'Invalid password for user ID: ' . $user->user_id);
            
            // Lock account after too many failed attempts
            if ($limitCheck['attempts'] >= 4) {
                User::update($user->user_id, ['status' => 'locked']);
                
                $auditService->logSecurityEvent('account_locked', 'Account locked due to too many failed attempts', [
                    'user_id' => $user->user_id,
                    'username' => $username
                ]);
                
                return [
                    'success' => false,
                    'message' => 'Account has been locked due to too many failed attempts. Please contact administrator.'
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Invalid credentials',
                'attempts_remaining' => $limitCheck['remaining'] - 1
            ];
        }

        // Successful login
        RateLimiter::clearLoginAttempts($username);
        self::login($user);
        
        $auditService = new AuditService();
        $auditService->logSuccessfulLogin($user->user_id);
        
        return [
            'success' => true,
            'message' => 'Login successful'
        ];
    }

    /**
     * Login user
     *
     * @param User $user
     * @return void
     */
    public static function login(User $user): void
    {
        Session::set('user_id', $user->user_id);
        Session::set('username', $user->username);
        Session::set('role_id', $user->role_id);
        Session::set('branch_id', $user->branch_id);
        Session::set('login_time', time());
        Session::regenerate();
    }

    /**
     * Logout user
     *
     * @return void
     */
    public static function logout(): void
    {
        $userId = self::id();
        
        if ($userId) {
            $auditService = new AuditService();
            $auditService->logLogout($userId);
        }
        
        Session::destroy();
    }

    /**
     * Hash password with enhanced security
     *
     * @param string $password
     * @return string
     * @throws \Exception
     */
    public static function hashPassword(string $password): string
    {
        // Validate password strength
        $strengthCheck = SecurityService::validatePasswordStrength($password);
        
        if (!$strengthCheck['valid']) {
            throw new \Exception(implode(', ', $strengthCheck['errors']));
        }

        // Check for common passwords
        if (SecurityService::isCommonPassword($password)) {
            throw new \Exception('Password is too common. Please choose a stronger password.');
        }

        // Use Argon2ID if available, otherwise use BCRYPT
        if (defined('PASSWORD_ARGON2ID')) {
            return password_hash($password, PASSWORD_ARGON2ID, [
                'memory_cost' => 65536,
                'time_cost' => 4,
                'threads' => 3
            ]);
        }

        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify password
     *
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Check if password needs rehashing
     *
     * @param string $hash
     * @return bool
     */
    public static function needsRehash(string $hash): bool
    {
        if (defined('PASSWORD_ARGON2ID')) {
            return password_needs_rehash($hash, PASSWORD_ARGON2ID);
        }
        
        return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Check if user has role
     *
     * @param string $roleSlug
     * @return bool
     */
    public static function hasRole(string $roleSlug): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }

        $role = \App\Models\Role::find($user->role_id);
        return $role && $role->role_slug === $roleSlug;
    }

    /**
     * Check if user has permission
     *
     * @param string $permission
     * @return bool
     */
    public static function can(string $permission): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }

        $role = \App\Models\Role::find($user->role_id);
        if (!$role) {
            return false;
        }

        $permissions = json_decode($role->permissions, true);
        
        // Super admin has all permissions
        if (isset($permissions['all']) && $permissions['all'] === true) {
            return true;
        }

        return isset($permissions[$permission]) && $permissions[$permission] === true;
    }

    /**
     * Check if user has any of the given roles
     *
     * @param array $roleSlugs
     * @return bool
     */
    public static function hasAnyRole(array $roleSlugs): bool
    {
        foreach ($roleSlugs as $roleSlug) {
            if (self::hasRole($roleSlug)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all of the given roles
     *
     * @param array $roleSlugs
     * @return bool
     */
    public static function hasAllRoles(array $roleSlugs): bool
    {
        foreach ($roleSlugs as $roleSlug) {
            if (!self::hasRole($roleSlug)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check if user has any of the given permissions
     *
     * @param array $permissions
     * @return bool
     */
    public static function canAny(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (self::can($permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all of the given permissions
     *
     * @param array $permissions
     * @return bool
     */
    public static function canAll(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!self::can($permission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get session age in seconds
     *
     * @return int
     */
    public static function sessionAge(): int
    {
        $loginTime = Session::get('login_time');
        return $loginTime ? time() - $loginTime : 0;
    }

    /**
     * Check if session should be refreshed
     *
     * @param int $maxAge
     * @return bool
     */
    public static function shouldRefreshSession(int $maxAge = 1800): bool
    {
        return self::sessionAge() > $maxAge;
    }

    /**
     * Refresh session
     *
     * @return void
     */
    public static function refreshSession(): void
    {
        if (self::check()) {
            Session::set('login_time', time());
            Session::regenerate();
        }
    }
}
