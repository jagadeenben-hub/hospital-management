<?php
// includes/sidebar.php
if (!isset($currentPage)) {
    $currentPage = 'dashboard';
}
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="brand-icon">
            <i class="fas fa-heart-pulse"></i>
        </div>
        <div>
            <div class="brand-title">AURA HEALTH</div>
            <div class="brand-subtitle">Enterprise Medical</div>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-category">Main Overview</div>
        
        <a href="index.php" class="nav-item <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="vitals.php" class="nav-item <?php echo $currentPage === 'vitals' ? 'active' : ''; ?>">
            <i class="fas fa-heart-pulse" style="color: var(--accent-rose);"></i>
            <span>Live ICU Vitals</span>
        </a>

        <div class="menu-category">Clinical Management</div>

        <a href="patients.php" class="nav-item <?php echo $currentPage === 'patients' ? 'active' : ''; ?>">
            <i class="fas fa-user-injured"></i>
            <span>Patients Record</span>
        </a>

        <a href="doctors.php" class="nav-item <?php echo $currentPage === 'doctors' ? 'active' : ''; ?>">
            <i class="fas fa-user-md"></i>
            <span>Doctors Directory</span>
        </a>

        <a href="appointments.php" class="nav-item <?php echo $currentPage === 'appointments' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-check"></i>
            <span>Appointments</span>
        </a>

        <a href="departments.php" class="nav-item <?php echo $currentPage === 'departments' ? 'active' : ''; ?>">
            <i class="fas fa-hospital-user"></i>
            <span>Departments & Beds</span>
        </a>

        <a href="lab_reports.php" class="nav-item <?php echo $currentPage === 'lab_reports' ? 'active' : ''; ?>">
            <i class="fas fa-microscope" style="color: var(--accent-purple);"></i>
            <span>Lab Reports</span>
        </a>

        <a href="ambulance.php" class="nav-item <?php echo $currentPage === 'ambulance' ? 'active' : ''; ?>">
            <i class="fas fa-truck-medical" style="color: var(--accent-rose);"></i>
            <span>Ambulance GPS</span>
        </a>

        <div class="menu-category">Operations</div>

        <a href="pharmacy.php" class="nav-item <?php echo $currentPage === 'pharmacy' ? 'active' : ''; ?>">
            <i class="fas fa-pills"></i>
            <span>Pharmacy Stock</span>
        </a>

        <a href="billing.php" class="nav-item <?php echo $currentPage === 'billing' ? 'active' : ''; ?>">
            <i class="fas fa-file-invoice-dollar"></i>
            <span>Billing & Invoices</span>
        </a>

        <div class="menu-category">Account</div>

        <a href="login.php" class="nav-item">
            <i class="fas fa-right-from-bracket" style="color: var(--accent-amber);"></i>
            <span>Logout / Relogin</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-profile-card">
            <img src="assets/images/doctor_female.jpg" alt="Admin Avatar" class="user-avatar">
            <div class="user-info">
                <div class="user-name">Dr. Priya Sharma</div>
                <div class="user-role">Medical Director</div>
            </div>
            <i class="fas fa-shield-halved" style="color: var(--accent-emerald);" title="Verified Admin"></i>
        </div>
    </div>
</aside>
