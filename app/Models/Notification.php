<?php
/**
 * Notification Model
 * 
 * Handles user notifications
 */

namespace App\Models;

class Notification extends Model
{
    protected string $table = 'notifications';
    protected string $primaryKey = 'notification_id';
    protected array $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'link',
        'is_read',
        'read_at'
    ];

    /**
     * Get user
     *
     * @return User|null
     */
    public function user(): ?User
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get unread notifications for user
     *
     * @param int $userId
     * @return array
     */
    public static function getUnread(int $userId): array
    {
        $sql = 'SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC';
        return self::query($sql, [$userId]);
    }

    /**
     * Get all notifications for user
     *
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public static function getUserNotifications(int $userId, int $limit = 50): array
    {
        $sql = 'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?';
        return self::query($sql, [$userId, $limit]);
    }

    /**
     * Get unread count for user
     *
     * @param int $userId
     * @return int
     */
    public static function getUnreadCount(int $userId): int
    {
        $sql = 'SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0';
        $result = self::query($sql, [$userId]);
        return $result[0]->count ?? 0;
    }

    /**
     * Mark as read
     *
     * @return bool
     */
    public function markAsRead(): bool
    {
        return self::update($this->notification_id, [
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Create notification
     *
     * @param int $userId
     * @param string $type
     * @param string $title
     * @param string $message
     * @param string|null $link
     * @return int|false
     */
    public static function createNotification(int $userId, string $type, string $title, string $message, ?string $link = null): int|false
    {
        return self::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'is_read' => 0
        ]);
    }

    /**
     * Mark all as read for user
     *
     * @param int $userId
     * @return bool
     */
    public static function markAllAsRead(int $userId): bool
    {
        $sql = 'UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = ? AND is_read = 0';
        $stmt = self::db()->prepare($sql);
        return $stmt->execute([$userId]);
    }

    /**
     * Delete old notifications
     *
     * @param int $days
     * @return bool
     */
    public static function deleteOld(int $days = 30): bool
    {
        $sql = 'DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)';
        $stmt = self::db()->prepare($sql);
        return $stmt->execute([$days]);
    }
}
