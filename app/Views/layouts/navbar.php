<?php
use App\Helpers\Auth;
use App\Services\NotificationService;

$user = Auth::user();
$role = $user ? \App\Models\Role::find($user->role_id) : null;

// Get notification data
$notificationService = new NotificationService();
$unreadCount = $user ? $notificationService->getUnreadCount($user->user_id) : 0;
$recentNotifications = $user ? $notificationService->getUnread($user->user_id) : [];
?>

<nav id="navbar" class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <button class="btn btn-link text-dark me-3" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <button class="btn btn-link text-dark d-lg-none me-3" id="mobileSidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <span class="navbar-brand mb-0 h1"><?= $pageTitle ?? 'Dashboard' ?></span>
        </div>
        
        <div class="ms-auto d-flex align-items-center">
            <!-- Notifications -->
            <?php if ($user): ?>
            <div class="dropdown me-3">
                <button class="btn btn-link position-relative" data-bs-toggle="dropdown">
                    <i class="fas fa-bell text-secondary" style="font-size: 20px;"></i>
                    <?php if ($unreadCount > 0): ?>
                        <span class="notification-badge"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                    <li><h6 class="dropdown-header">Notifications</h6></li>
                    <?php if (empty($recentNotifications)): ?>
                        <li><a class="dropdown-item text-muted" href="#">No new notifications</a></li>
                    <?php else: ?>
                        <?php foreach (array_slice($recentNotifications, 0, 5) as $notification): ?>
                            <li>
                                <a class="dropdown-item" href="<?= $notification->link ?: '/notifications' ?>">
                                    <i class="fas fa-bell text-primary me-2"></i>
                                    <?= htmlspecialchars(substr($notification->message, 0, 50)) ?>...
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center" href="/notifications">View All</a></li>
                </ul>
            </div>
            <?php endif; ?>
            
            <!-- User Profile -->
            <?php if ($user): ?>
                <div class="dropdown user-dropdown">
                    <button class="btn btn-link d-flex align-items-center" data-bs-toggle="dropdown">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                            <?= strtoupper(substr($user->first_name, 0, 1)) ?>
                        </div>
                        <div class="d-none d-md-block text-start">
                            <div class="fw-bold"><?= htmlspecialchars($user->first_name . ' ' . $user->last_name) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($role ? $role->role_name : 'User') ?></div>
                        </div>
                        <i class="fas fa-chevron-down ms-2 text-secondary"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">My Account</h6></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-user me-2"></i>Profile
                        </a></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-cog me-2"></i>Settings
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/logout">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="/login" class="btn btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
