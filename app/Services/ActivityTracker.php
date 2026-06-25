<?php
/**
 * Activity Tracker Service
 * 
 * Tracks user activity for security monitoring and analytics
 */

namespace App\Services;

use App\Models\ActivityLog;
use App\Helpers\Auth;
use App\Services\SecurityService;

class ActivityTracker extends Service
{
    /**
     * Track page view
     *
     * @param string $page
     * @return void
     */
    public static function trackPageView(string $page): void
    {
        self::trackActivity('page_view', $page, [
            'url' => $_SERVER['REQUEST_URI'] ?? null,
            'method' => $_SERVER['REQUEST_METHOD'] ?? null
        ]);
    }

    /**
     * Track form submission
     *
     * @param string $form
     * @return void
     */
    public static function trackFormSubmission(string $form): void
    {
        self::trackActivity('form_submission', $form, [
            'method' => $_SERVER['REQUEST_METHOD'] ?? null
        ]);
    }

    /**
     * Track API call
     *
     * @param string $endpoint
     * @param string $method
     * @return void
     */
    public static function trackApiCall(string $endpoint, string $method): void
    {
        self::trackActivity('api_call', $endpoint, [
            'method' => $method
        ]);
    }

    /**
     * Track data export
     *
     * @param string $dataType
     * @param int $recordCount
     * @return void
     */
    public static function trackDataExport(string $dataType, int $recordCount): void
    {
        self::trackActivity('data_export', $dataType, [
            'record_count' => $recordCount
        ]);
    }

    /**
     * Track data modification
     *
     * @param string $entityType
     * @param int $entityId
     * @param string $action
     * @return void
     */
    public static function trackDataModification(string $entityType, int $entityId, string $action): void
    {
        self::trackActivity('data_modification', $entityType, [
            'entity_id' => $entityId,
            'action' => $action
        ]);
    }

    /**
     * Track file download
     *
     * @param string $file
     * @return void
     */
    public static function trackFileDownload(string $file): void
    {
        self::trackActivity('file_download', $file);
    }

    /**
     * Track file upload
     *
     * @param string $file
     * @param string $category
     * @return void
     */
    public static function trackFileUpload(string $file, string $category): void
    {
        self::trackActivity('file_upload', $file, [
            'category' => $category
        ]);
    }

    /**
     * Track search query
     *
     * @param string $query
     * @param string $searchType
     * @return void
     */
    public static function trackSearch(string $query, string $searchType): void
    {
        self::trackActivity('search', $searchType, [
            'query' => $query
        ]);
    }

    /**
     * Track authentication attempt
     *
     * @param string $type
     * @param bool $success
     * @return void
     */
    public static function trackAuthAttempt(string $type, bool $success): void
    {
        self::trackActivity('auth_attempt', $type, [
            'success' => $success
        ]);
    }

    /**
     * Track permission check
     *
     * @param string $permission
     * @param bool $granted
     * @return void
     */
    public static function trackPermissionCheck(string $permission, bool $granted): void
    {
        self::trackActivity('permission_check', $permission, [
            'granted' => $granted
        ]);
    }

    /**
     * Track activity
     *
     * @param string $activityType
     * @param string $target
     * @param array $metadata
     * @return void
     */
    private static function trackActivity(string $activityType, string $target, array $metadata = []): void
    {
        $data = [
            'user_id' => Auth::id(),
            'user_type' => Auth::check() ? 'user' : 'system',
            'action' => $activityType,
            'entity_type' => 'activity',
            'entity_id' => null,
            'description' => "$activityType: $target",
            'old_values' => json_encode($metadata),
            'new_values' => null,
            'ip_address' => SecurityService::getClientIp(),
            'user_agent' => SecurityService::getUserAgent(),
            'session_id' => session_id()
        ];

        ActivityLog::create($data);
    }

    /**
     * Get user activity timeline
     *
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public static function getUserTimeline(int $userId, int $limit = 100): array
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
     * Get activity statistics
     *
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public static function getActivityStatistics(string $fromDate, string $toDate): array
    {
        $sql = 'SELECT 
                    action,
                    COUNT(*) as count,
                    COUNT(DISTINCT user_id) as unique_users
                FROM activity_logs 
                WHERE created_at BETWEEN ? AND ?
                GROUP BY action
                ORDER BY count DESC';
        
        return ActivityLog::query($sql, [$fromDate, $toDate]);
    }

    /**
     * Get most active users
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int $limit
     * @return array
     */
    public static function getMostActiveUsers(string $fromDate, string $toDate, int $limit = 10): array
    {
        $sql = 'SELECT 
                    user_id,
                    COUNT(*) as activity_count
                FROM activity_logs 
                WHERE created_at BETWEEN ? AND ?
                AND user_id IS NOT NULL
                GROUP BY user_id
                ORDER BY activity_count DESC
                LIMIT ?';
        
        return ActivityLog::query($sql, [$fromDate, $toDate, $limit]);
    }

    /**
     * Detect anomalous activity
     *
     * @param int $userId
     * @return array
     */
    public static function detectAnomalies(int $userId): array
    {
        $anomalies = [];
        
        // Check for rapid successive actions
        $recentActions = ActivityLog::query(
            'SELECT * FROM activity_logs 
             WHERE user_id = ? 
             AND created_at > DATE_SUB(NOW(), INTERVAL 1 MINUTE)',
            [$userId]
        );
        
        if (count($recentActions) > 20) {
            $anomalies[] = [
                'type' => 'rapid_actions',
                'severity' => 'high',
                'description' => 'User performed more than 20 actions in 1 minute',
                'count' => count($recentActions)
            ];
        }
        
        // Check for access from multiple IPs
        $ips = ActivityLog::query(
            'SELECT DISTINCT ip_address 
             FROM activity_logs 
             WHERE user_id = ? 
             AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)',
            [$userId]
        );
        
        if (count($ips) > 3) {
            $anomalies[] = [
                'type' => 'multiple_ips',
                'severity' => 'medium',
                'description' => 'User accessed from multiple IPs in 1 hour',
                'ip_count' => count($ips)
            ];
        }
        
        // Check for unusual time access
        $nightActions = ActivityLog::query(
            'SELECT * FROM activity_logs 
             WHERE user_id = ? 
             AND HOUR(created_at) BETWEEN 0 AND 5
             AND created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)',
            [$userId]
        );
        
        if (count($nightActions) > 10) {
            $anomalies[] = [
                'type' => 'unusual_time',
                'severity' => 'low',
                'description' => 'User accessed system during unusual hours',
                'count' => count($nightActions)
            ];
        }
        
        return $anomalies;
    }

    /**
     * Get session activity
     *
     * @param string $sessionId
     * @return array
     */
    public static function getSessionActivity(string $sessionId): array
    {
        return ActivityLog::query(
            'SELECT * FROM activity_logs 
             WHERE session_id = ? 
             ORDER BY created_at ASC',
            [$sessionId]
        );
    }

    /**
     * Get activity heatmap data
     *
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public static function getActivityHeatmap(string $fromDate, string $toDate): array
    {
        $sql = 'SELECT 
                    DATE(created_at) as date,
                    HOUR(created_at) as hour,
                    COUNT(*) as count
                FROM activity_logs 
                WHERE created_at BETWEEN ? AND ?
                GROUP BY DATE(created_at), HOUR(created_at)
                ORDER BY date, hour';
        
        return ActivityLog::query($sql, [$fromDate, $toDate]);
    }
}
