<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Notifications</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        All Notifications
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge bg-primary ms-2"><?= $unreadCount ?> Unread</span>
                        <?php endif; ?>
                    </h5>
                    <?php if ($unreadCount > 0): ?>
                        <a href="/notifications/read-all" class="btn btn-sm btn-primary" onclick="return confirm('Mark all notifications as read?')">
                            <i class="fas fa-check-double me-2"></i>Mark All Read
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if (empty($notifications)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No notifications found</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($notifications as $notification): ?>
                                <div class="list-group-item <?= $notification->is_read ? '' : 'bg-light' ?>">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <?= htmlspecialchars($notification->title) ?>
                                                <?php if (!$notification->is_read): ?>
                                                    <span class="badge bg-primary ms-2">New</span>
                                                <?php endif; ?>
                                            </h6>
                                            <p class="mb-1 text-muted"><?= htmlspecialchars($notification->message) ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                <?= date('M d, Y H:i', strtotime($notification->created_at)) ?>
                                            </small>
                                        </div>
                                        <div class="ms-3">
                                            <?php if ($notification->link): ?>
                                                <a href="<?= htmlspecialchars($notification->link) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if (!$notification->is_read): ?>
                                                <a href="/notifications/<?= $notification->notification_id ?>/read" class="btn btn-sm btn-outline-success ms-1">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
