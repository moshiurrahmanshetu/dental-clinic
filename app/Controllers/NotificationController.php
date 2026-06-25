<?php
/**
 * Notification Controller
 * 
 * Handles notification management
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    private $notificationService;

    public function __construct()
    {
        $this->notificationService = new NotificationService();
    }

    /**
     * Display notifications
     */
    public function index(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        $notifications = $this->notificationService->getUserNotifications($user->user_id);
        $unreadCount = $this->notificationService->getUnreadCount($user->user_id);

        $pageTitle = 'Notifications';
        $breadcrumbs = ['Notifications'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/notifications/index.php';
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id): void
    {
        $this->requireAuth();

        $result = $this->notificationService->markAsRead($id);

        if ($result) {
            $_SESSION['success'] = 'Notification marked as read';
        } else {
            $_SESSION['error'] = 'Failed to mark notification as read';
        }

        header('Location: /notifications');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        $result = $this->notificationService->markAllAsRead($user->user_id);

        if ($result) {
            $_SESSION['success'] = 'All notifications marked as read';
        } else {
            $_SESSION['error'] = 'Failed to mark notifications as read';
        }

        header('Location: /notifications');
    }

    /**
     * Get unread count (AJAX)
     */
    public function unreadCount(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        $count = $this->notificationService->getUnreadCount($user->user_id);

        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
    }

    /**
     * Get recent notifications (AJAX)
     */
    public function recent(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        $notifications = $this->notificationService->getUnread($user->user_id);

        header('Content-Type: application/json');
        echo json_encode($notifications);
    }
}
