<?php
use App\Helpers\Auth;

$user = Auth::user();
$role = $user ? \App\Models\Role::find($user->role_id) : null;
$roleSlug = $role ? $role->role_slug : 'guest';
?>

<aside id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-tooth"></i>
        </div>
        <h3>Dental Clinic</h3>
    </div>
    
    <nav class="nav flex-column mt-3">
        <?php if ($roleSlug === 'super_admin' || $roleSlug === 'clinic_admin'): ?>
            <!-- Admin Menu -->
            <a class="nav-link" href="/admin/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="/patients">
                <i class="fas fa-users"></i>
                <span>Patients</span>
            </a>
            <a class="nav-link" href="/appointments">
                <i class="fas fa-calendar-alt"></i>
                <span>Appointments</span>
            </a>
            <a class="nav-link" href="/treatments">
                <i class="fas fa-tooth"></i>
                <span>Treatments</span>
            </a>
            <a class="nav-link" href="/billing/invoices">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Billing</span>
            </a>
            <a class="nav-link" href="/staff/doctors">
                <i class="fas fa-user-md"></i>
                <span>Staff</span>
            </a>
            <a class="nav-link" href="/reports">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
            <a class="nav-link" href="/settings/general">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
            <?php if ($roleSlug === 'super_admin'): ?>
                <a class="nav-link" href="/admin/role-management">
                    <i class="fas fa-user-tag"></i>
                    <span>Role Management</span>
                </a>
            <?php endif; ?>
            
        <?php elseif ($roleSlug === 'doctor'): ?>
            <!-- Doctor Menu -->
            <a class="nav-link" href="/doctor/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="/appointments">
                <i class="fas fa-calendar-alt"></i>
                <span>My Appointments</span>
            </a>
            <a class="nav-link" href="/patients">
                <i class="fas fa-users"></i>
                <span>Patients</span>
            </a>
            <a class="nav-link" href="/treatments/sessions">
                <i class="fas fa-tooth"></i>
                <span>Treatment Sessions</span>
            </a>
            <a class="nav-link" href="/treatments/prescriptions">
                <i class="fas fa-prescription"></i>
                <span>Prescriptions</span>
            </a>
            <a class="nav-link" href="/staff/schedules">
                <i class="fas fa-clock"></i>
                <span>My Schedule</span>
            </a>
            <a class="nav-link" href="/staff/leaves">
                <i class="fas fa-calendar-times"></i>
                <span>Leave Requests</span>
            </a>
            <a class="nav-link" href="/reports/doctor-performance">
                <i class="fas fa-chart-line"></i>
                <span>My Performance</span>
            </a>
            
        <?php elseif ($roleSlug === 'assistant'): ?>
            <!-- Assistant Menu -->
            <a class="nav-link" href="/assistant/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="/appointments">
                <i class="fas fa-calendar-alt"></i>
                <span>Appointments</span>
            </a>
            <a class="nav-link" href="/patients">
                <i class="fas fa-users"></i>
                <span>Patients</span>
            </a>
            <a class="nav-link" href="/treatments/sessions">
                <i class="fas fa-tooth"></i>
                <span>Treatment Sessions</span>
            </a>
            <a class="nav-link" href="/staff/schedules">
                <i class="fas fa-clock"></i>
                <span>My Schedule</span>
            </a>
            <a class="nav-link" href="/staff/leaves">
                <i class="fas fa-calendar-times"></i>
                <span>Leave Requests</span>
            </a>
            
        <?php elseif ($roleSlug === 'receptionist'): ?>
            <!-- Receptionist Menu -->
            <a class="nav-link" href="/reception/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="/appointments">
                <i class="fas fa-calendar-alt"></i>
                <span>Appointments</span>
            </a>
            <a class="nav-link" href="/patients">
                <i class="fas fa-users"></i>
                <span>Patients</span>
            </a>
            <a class="nav-link" href="/billing/invoices">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Invoices</span>
            </a>
            <a class="nav-link" href="/billing/payments">
                <i class="fas fa-money-bill-wave"></i>
                <span>Payments</span>
            </a>
            <a class="nav-link" href="/reports/due-collection">
                <i class="fas fa-exclamation-circle"></i>
                <span>Due Collection</span>
            </a>
            
        <?php elseif ($roleSlug === 'patient'): ?>
            <!-- Patient Menu -->
            <a class="nav-link" href="/patient/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="/appointments">
                <i class="fas fa-calendar-alt"></i>
                <span>My Appointments</span>
            </a>
            <a class="nav-link" href="/treatments/plans">
                <i class="fas fa-clipboard-list"></i>
                <span>Treatment Plans</span>
            </a>
            <a class="nav-link" href="/treatments/sessions">
                <i class="fas fa-tooth"></i>
                <span>Treatment History</span>
            </a>
            <a class="nav-link" href="/treatments/prescriptions">
                <i class="fas fa-prescription"></i>
                <span>Prescriptions</span>
            </a>
            <a class="nav-link" href="/billing/invoices">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>My Invoices</span>
            </a>
            <a class="nav-link" href="/billing/payments">
                <i class="fas fa-money-bill-wave"></i>
                <span>Payment History</span>
            </a>
            
        <?php else: ?>
            <!-- Guest/Default Menu -->
            <a class="nav-link" href="/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="/patients">
                <i class="fas fa-users"></i>
                <span>Patients</span>
            </a>
            <a class="nav-link" href="/appointments">
                <i class="fas fa-calendar-alt"></i>
                <span>Appointments</span>
            </a>
        <?php endif; ?>
    </nav>
</aside>
