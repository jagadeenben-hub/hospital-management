<?php
$pageTitle = "Appointments Schedule";
$currentPage = "appointments";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Appointment Bookings & Schedule</h1>
        <p class="page-subtitle">Manage OPD consultations, follow-ups, and telemedicine sessions</p>
    </div>
    <button class="btn-primary" onclick="openModal('quickAppointmentModal')">
        <i class="fas fa-calendar-plus"></i> New Appointment
    </button>
</div>

<!-- Stats Row -->
<div class="dashboard-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
    <div class="stat-card" style="--card-accent: #0284c7; --icon-bg: #e0f2fe; --icon-color: #0284c7;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
            <span class="stat-badge badge-up">Today</span>
        </div>
        <div class="stat-value">340</div>
        <div class="stat-label">Scheduled Appointments Today</div>
    </div>

    <div class="stat-card" style="--card-accent: #10b981; --icon-bg: #d1fae5; --icon-color: #10b981;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <span class="stat-badge badge-up">78% Rate</span>
        </div>
        <div class="stat-value">265</div>
        <div class="stat-label">Completed Consultations</div>
    </div>

    <div class="stat-card" style="--card-accent: #f59e0b; --icon-bg: #fef3c7; --icon-color: #f59e0b;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <span class="stat-badge badge-down">75 Remaining</span>
        </div>
        <div class="stat-value">75</div>
        <div class="stat-label">Pending In Queue</div>
    </div>
</div>

<!-- Appointments Schedule Table -->
<div class="card">
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Appt ID</th>
                    <th>Patient Name</th>
                    <th>Doctor</th>
                    <th>Department</th>
                    <th>Date & Time</th>
                    <th>Consultation Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#APT-5510</strong></td>
                    <td><strong>Karthik Raja</strong></td>
                    <td>Dr. Rajesh Kumar</td>
                    <td>Cardiology</td>
                    <td>10 Aug 2026, 10:30 AM</td>
                    <td><span class="status-pill active"><i class="fas fa-hospital-user"></i> In-Person</span></td>
                    <td><span class="status-pill scheduled">Scheduled</span></td>
                    <td>
                        <button class="btn-primary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Appointment Marked as Complete!', 'success')">
                            <i class="fas fa-check"></i> Complete
                        </button>
                    </td>
                </tr>

                <tr>
                    <td><strong>#APT-5509</strong></td>
                    <td><strong>Divya Bharathi</strong></td>
                    <td>Dr. Ananya Roy</td>
                    <td>Neurology</td>
                    <td>10 Aug 2026, 11:15 AM</td>
                    <td><span class="status-pill" style="background: rgba(139, 92, 246, 0.1); color: #7c3aed;"><i class="fas fa-video"></i> Video Call</span></td>
                    <td><span class="status-pill scheduled">Scheduled</span></td>
                    <td>
                        <button class="btn-primary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Appointment Marked as Complete!', 'success')">
                            <i class="fas fa-check"></i> Complete
                        </button>
                    </td>
                </tr>

                <tr>
                    <td><strong>#APT-5508</strong></td>
                    <td><strong>Subramaniam N</strong></td>
                    <td>Dr. Vikram Seth</td>
                    <td>Orthopedics</td>
                    <td>10 Aug 2026, 09:00 AM</td>
                    <td><span class="status-pill active"><i class="fas fa-hospital-user"></i> In-Person</span></td>
                    <td><span class="status-pill completed">Completed</span></td>
                    <td>
                        <button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Receipt printed for #APT-5508', 'info')">
                            <i class="fas fa-print"></i> Receipt
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
