<?php
/**
 * Audit Service
 * 
 * Handles comprehensive activity logging for audit trail following OWASP standards
 */

namespace App\Services;

use App\Models\ActivityLog;
use App\Helpers\Auth;
use App\Services\SecurityService;

class AuditService extends Service
{
    /**
     * Log an activity with comprehensive tracking
     *
     * @param string $action
     * @param string $entityType
     * @param int|null $entityId
     * @param string|null $description
     * @param array|null $oldValues
     * @param array|null $newValues
     * @return bool
     */
    public function log(string $action, string $entityType, ?int $entityId, ?string $description = null, ?array $oldValues = null, ?array $newValues = null): bool
    {
        $data = [
            'user_id' => Auth::id(),
            'user_type' => Auth::check() ? 'user' : 'system',
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => SecurityService::getClientIp(),
            'user_agent' => SecurityService::getUserAgent(),
            'session_id' => session_id()
        ];

        return ActivityLog::create($data) > 0;
    }

    /**
     * Log security event
     *
     * @param string $event
     * @param string $description
     * @param array $metadata
     * @return bool
     */
    public function logSecurityEvent(string $event, string $description, array $metadata = []): bool
    {
        $data = [
            'user_id' => Auth::id(),
            'user_type' => Auth::check() ? 'user' : 'system',
            'action' => 'security',
            'entity_type' => 'security_event',
            'entity_id' => null,
            'description' => $event . ': ' . $description,
            'old_values' => json_encode($metadata),
            'new_values' => null,
            'ip_address' => SecurityService::getClientIp(),
            'user_agent' => SecurityService::getUserAgent(),
            'session_id' => session_id()
        ];

        return ActivityLog::create($data) > 0;
    }

    /**
     * Log failed login attempt
     *
     * @param string $email
     * @param string $reason
     * @return bool
     */
    public function logFailedLogin(string $email, string $reason): bool
    {
        return $this->logSecurityEvent('failed_login', $reason, [
            'email' => $email,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Log successful login
     *
     * @param int $userId
     * @return bool
     */
    public function logSuccessfulLogin(int $userId): bool
    {
        return $this->log('login', 'user', $userId, 'User logged in successfully');
    }

    /**
     * Log logout
     *
     * @param int $userId
     * @return bool
     */
    public function logLogout(int $userId): bool
    {
        return $this->log('logout', 'user', $userId, 'User logged out');
    }

    /**
     * Log password change
     *
     * @param int $userId
     * @return bool
     */
    public function logPasswordChange(int $userId): bool
    {
        return $this->log('password_change', 'user', $userId, 'User changed password');
    }

    /**
     * Log suspicious activity
     *
     * @param string $activity
     * @param array $details
     * @return bool
     */
    public function logSuspiciousActivity(string $activity, array $details = []): bool
    {
        return $this->logSecurityEvent('suspicious_activity', $activity, $details);
    }

    /**
     * Log data access
     *
     * @param string $entityType
     * @param int $entityId
     * @param string $accessType
     * @return bool
     */
    public function logDataAccess(string $entityType, int $entityId, string $accessType = 'read'): bool
    {
        return $this->log('data_access', $entityType, $entityId, "Data $accessType access");
    }

    /**
     * Log privilege escalation attempt
     *
     * @param string $attemptedRole
     * @return bool
     */
    public function logPrivilegeEscalation(string $attemptedRole): bool
    {
        return $this->logSecurityEvent('privilege_escalation', 'Attempted to escalate to role: ' . $attemptedRole);
    }

    /**
     * Log configuration change
     *
     * @param string $configKey
     * @param mixed $oldValue
     * @param mixed $newValue
     * @return bool
     */
    public function logConfigChange(string $configKey, $oldValue, $newValue): bool
    {
        return $this->log('config_change', 'system', null, "Configuration changed: $configKey", [
            'old' => $oldValue,
            'new' => $newValue
        ], [
            'key' => $configKey,
            'old' => $oldValue,
            'new' => $newValue
        ]);
    }

    /**
     * Get activity logs for an entity
     *
     * @param string $entityType
     * @param int $entityId
     * @param int $limit
     * @return array
     */
    public function getEntityLogs(string $entityType, int $entityId, int $limit = 50): array
    {
        return ActivityLog::query(
            'SELECT * FROM activity_logs 
             WHERE entity_type = ? AND entity_id = ? 
             ORDER BY created_at DESC 
             LIMIT ?',
            [$entityType, $entityId, $limit]
        );
    }

    /**
     * Get user activity logs
     *
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public function getUserLogs(int $userId, int $limit = 50): array
    {
        return ActivityLog::query(
            'SELECT * FROM activity_logs 
             WHERE user_id = ? 
             ORDER BY created_at DESC 
             LIMIT ?',
            [$userId, $limit]
        );
    }

    /**
     * Get security events
     *
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getSecurityEvents(string $fromDate, string $toDate): array
    {
        return ActivityLog::query(
            'SELECT * FROM activity_logs 
             WHERE action = "security" 
             AND created_at BETWEEN ? AND ? 
             ORDER BY created_at DESC',
            [$fromDate, $toDate]
        );
    }

    /**
     * Get failed login attempts
     *
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getFailedLogins(string $fromDate, string $toDate): array
    {
        return ActivityLog::query(
            'SELECT * FROM activity_logs 
             WHERE action = "security" 
             AND description LIKE "failed_login:%"
             AND created_at BETWEEN ? AND ? 
             ORDER BY created_at DESC',
            [$fromDate, $toDate]
        );
    }

    /**
     * Get audit trail report
     *
     * @param string $fromDate
     * @param string $toDate
     * @param string $action
     * @return array
     */
    public function getAuditReport(string $fromDate, string $toDate, ?string $action = null): array
    {
        $sql = 'SELECT * FROM activity_logs WHERE created_at BETWEEN ? AND ?';
        $params = [$fromDate, $toDate];
        
        if ($action) {
            $sql .= ' AND action = ?';
            $params[] = $action;
        }
        
        $sql .= ' ORDER BY created_at DESC';
        
        return ActivityLog::query($sql, $params);
    }

    /**
     * Get user activity summary
     *
     * @param int $userId
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getUserActivitySummary(int $userId, string $fromDate, string $toDate): array
    {
        $sql = 'SELECT 
                    action,
                    entity_type,
                    COUNT(*) as count
                FROM activity_logs 
                WHERE user_id = ? 
                AND created_at BETWEEN ? AND ?
                GROUP BY action, entity_type
                ORDER BY count DESC';
        
        return ActivityLog::query($sql, [$userId, $fromDate, $toDate]);
    }
}
