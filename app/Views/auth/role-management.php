<?php
$pageTitle = 'Role Management';
$breadcrumbs = ['Admin', 'Role Management'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Role Management</h3>
                </div>
                <div class="card-body">
                    <!-- Search and Filters -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search by name, email, or phone">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="roleFilter">
                                <option value="">All Roles</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role->role_id ?>"><?= htmlspecialchars($role->role_name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary" onclick="searchUsers()">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Current Role</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                                <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No users found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($user->first_name . ' ' . $user->last_name) ?></td>
                                        <td><?= htmlspecialchars($user->email) ?></td>
                                        <td><?= htmlspecialchars($user->phone) ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= htmlspecialchars($user->role_name) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $user->status === 'active' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($user->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="showAssignModal(<?= $user->user_id ?>, '<?= htmlspecialchars($user->first_name . ' ' . $user->last_name) ?>', <?= $user->role_id ?>)">
                                                <i class="fas fa-user-tag"></i> Assign Role
                                            </button>
                                            <?php if ($user->role_slug !== 'patient'): ?>
                                                <button class="btn btn-sm btn-warning" onclick="removeStaffRole(<?= $user->user_id ?>)">
                                                    <i class="fas fa-user-minus"></i> Remove Staff
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assign Role Modal -->
<div class="modal fade" id="assignRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignRoleForm">
                    <input type="hidden" id="assignUserId" name="user_id">
                    
                    <div class="mb-3">
                        <label>User</label>
                        <input type="text" class="form-control" id="assignUserName" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="new_role_id" class="form-label">New Role</label>
                        <select class="form-select" id="new_role_id" name="role_id" required>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role->role_id ?>"><?= htmlspecialchars($role->role_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="keep_patient_access" name="keep_patient_access">
                            <label class="form-check-label" for="keep_patient_access">
                                Keep Patient Access
                            </label>
                        </div>
                        <small class="text-muted">If checked, the user will maintain patient profile while gaining staff access</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="assignRole()">Assign Role</button>
            </div>
        </div>
    </div>
</div>

<script>
function showAssignModal(userId, userName, currentRoleId) {
    document.getElementById('assignUserId').value = userId;
    document.getElementById('assignUserName').value = userName;
    document.getElementById('new_role_id').value = currentRoleId;
    
    var modal = new bootstrap.Modal(document.getElementById('assignRoleModal'));
    modal.show();
}

function assignRole() {
    const form = document.getElementById('assignRoleForm');
    const formData = new FormData(form);
    
    fetch('/admin/role-management/assign', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Error assigning role');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error assigning role');
    });
}

function removeStaffRole(userId) {
    if (confirm('Are you sure you want to remove the staff role? This will revert the user to patient role.')) {
        const formData = new FormData();
        formData.append('user_id', userId);
        
        fetch('/admin/role-management/remove-staff-role', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Error removing staff role');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error removing staff role');
        });
    }
}

function searchUsers() {
    const search = document.getElementById('searchInput').value;
    const roleId = document.getElementById('roleFilter').value;
    
    const params = new URLSearchParams();
    if (search) params.append('search', search);
    if (roleId) params.append('role_id', roleId);
    
    window.location.href = '/admin/role-management?' + params.toString();
}
</script>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
