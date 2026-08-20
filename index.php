<?php
$pageTitle = "Executive Dashboard";
$currentPage = "dashboard";
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner Header -->
<div class="card" style="background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(2, 132, 199, 0.85) 100%), url('assets/images/hospital_banner.jpg') center/cover; color: white; padding: 36px; margin-bottom: 28px; border: none;">
    <div style="max-width: 650px;">
        <span class="status-pill active" style="background: rgba(16, 185, 129, 0.25); color: #34d399; margin-bottom: 12px;">
            <i class="fas fa-circle-check"></i> System Operational • 24/7 Monitoring
        </span>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 32px; font-weight: 800; margin-bottom: 10px;">
            Welcome to Aura Medical Center Dashboard
        </h1>
        <p style="color: #cbd5e1; font-size: 15px; line-height: 1.6; margin-bottom: 20px;">
            Real-time management portal for outpatient tracking, clinical operations, bed occupancy, and emergency response units.
        </p>
        <div style="display: flex; gap: 12px;">
            <button class="btn-primary" onclick="openModal('quickAppointmentModal')">
                <i class="fas fa-calendar-plus"></i> Schedule Appointment
            </button>
            <button class="btn-secondary" style="background: rgba(255,255,255,0.15); color: white; border: 1px solid rgba(255,255,255,0.3);" onclick="showToast('Downloading Daily Operations Summary PDF...', 'info')">
                <i class="fas fa-file-pdf"></i> Daily Report
            </button>
        </div>
    </div>
</div>

<!-- Key Performance Indicators (KPI Cards) -->
<div class="dashboard-grid">
    <div class="stat-card" style="--card-accent: #0284c7; --icon-bg: #e0f2fe; --icon-color: #0284c7;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-procedures"></i></div>
            <span class="stat-badge badge-up"><i class="fas fa-arrow-up"></i> +12.5%</span>
        </div>
        <div class="stat-value counter-val" data-target="1420">0</div>
        <div class="stat-label">Total In-Patients Managed</div>
    </div>

    <div class="stat-card" style="--card-accent: #10b981; --icon-bg: #d1fae5; --icon-color: #10b981;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-user-md"></i></div>
            <span class="stat-badge badge-up"><i class="fas fa-check"></i> On Duty</span>
        </div>
        <div class="stat-value counter-val" data-target="86">0</div>
        <div class="stat-label">Specialist Doctors Available</div>
    </div>

    <div class="stat-card" style="--card-accent: #f59e0b; --icon-bg: #fef3c7; --icon-color: #f59e0b;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            <span class="stat-badge badge-up"><i class="fas fa-arrow-up"></i> +8.4%</span>
        </div>
        <div class="stat-value counter-val" data-target="340">0</div>
        <div class="stat-label">Appointments Scheduled Today</div>
    </div>

    <div class="stat-card" style="--card-accent: #f43f5e; --icon-bg: #ffe4e6; --icon-color: #f43f5e;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-ambulance"></i></div>
            <span class="stat-badge badge-down"><i class="fas fa-triangle-exclamation"></i> 82% Bed Cap</span>
        </div>
        <div class="stat-value counter-val" data-target="48">0</div>
        <div class="stat-label">ICU & Emergency Occupancy</div>
    </div>
</div>

<!-- Charts & Quick Overview Grid -->
<div class="analytics-grid">
    <!-- Interactive Canvas Line Chart -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <div>
                <h3 class="card-title"><i class="fas fa-chart-line" style="color: var(--primary);"></i> Patient Admission Trends (2026)</h3>
                <p class="card-subtitle">Monthly breakdown of inpatient registrations and emergency admissions</p>
            </div>
            <div style="display: flex; gap: 8px;">
                <span class="status-pill active" style="font-size: 11px;"><i class="fas fa-circle" style="font-size: 8px;"></i> Live Updates</span>
            </div>
        </div>
        <div style="width: 100%; height: 280px; position: relative;">
            <canvas id="patientTrendChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div>

    <!-- Department Capacity Overview Card -->
    <div class="card">
        <h3 class="card-title"><i class="fas fa-hospital-symbol" style="color: var(--accent-purple);"></i> Ward Occupancy</h3>
        <p class="card-subtitle">Current status of hospital wings</p>

        <div style="display: flex; flex-direction: column; gap: 18px; margin-top: 10px;">
            <div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                    <span>Intensive Care Unit (ICU)</span>
                    <span style="color: var(--accent-rose);">18 / 20 Beds (90%)</span>
                </div>
                <div style="width: 100%; height: 8px; background: var(--border-color); border-radius: 99px; overflow: hidden;">
                    <div style="width: 90%; height: 100%; background: var(--accent-rose); border-radius: 99px;"></div>
                </div>
            </div>

            <div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                    <span>Cardiology Ward</span>
                    <span style="color: var(--primary);">32 / 40 Beds (80%)</span>
                </div>
                <div style="width: 100%; height: 8px; background: var(--border-color); border-radius: 99px; overflow: hidden;">
                    <div style="width: 80%; height: 100%; background: var(--primary); border-radius: 99px;"></div>
                </div>
            </div>

            <div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                    <span>Pediatrics Unit</span>
                    <span style="color: var(--accent-emerald);">14 / 30 Beds (46%)</span>
                </div>
                <div style="width: 100%; height: 8px; background: var(--border-color); border-radius: 99px; overflow: hidden;">
                    <div style="width: 46%; height: 100%; background: var(--accent-emerald); border-radius: 99px;"></div>
                </div>
            </div>

            <div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                    <span>General Surgery Wing</span>
                    <span style="color: var(--accent-amber);">25 / 35 Beds (71%)</span>
                </div>
                <div style="width: 100%; height: 8px; background: var(--border-color); border-radius: 99px; overflow: hidden;">
                    <div style="width: 71%; height: 100%; background: var(--accent-amber); border-radius: 99px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Admissions Table -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h3 class="card-title"><i class="fas fa-clock-rotate-left" style="color: var(--accent-teal);"></i> Recent Patient Registrations</h3>
            <p class="card-subtitle">Showing recent admissions across emergency and outpatient units</p>
        </div>
        <a href="patients.php" class="btn-secondary" style="font-size: 13px; padding: 8px 16px;">
            View All Patients <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Patient ID</th>
                    <th>Patient Name</th>
                    <th>Age / Gender</th>
                    <th>Department</th>
                    <th>Assigned Doctor</th>
                    <th>Admission Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#PAT-9821</strong></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">SK</div>
                            <div>
                                <strong>Suresh Kumar</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">Blood: O+</div>
                            </div>
                        </div>
                    </td>
                    <td>45 Yrs / Male</td>
                    <td>Cardiology</td>
                    <td>Dr. Rajesh Kumar</td>
                    <td>10 Aug 2026, 09:15 AM</td>
                    <td><span class="status-pill critical">Emergency</span></td>
                    <td>
                        <button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Opening Patient File #PAT-9821', 'info')">
                            <i class="fas fa-eye"></i> Details
                        </button>
                    </td>
                </tr>

                <tr>
                    <td><strong>#PAT-9820</strong></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">AP</div>
                            <div>
                                <strong>Anita Patel</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">Blood: B+</div>
                            </div>
                        </div>
                    </td>
                    <td>32 Yrs / Female</td>
                    <td>Neurology</td>
                    <td>Dr. Ananya Roy</td>
                    <td>10 Aug 2026, 08:40 AM</td>
                    <td><span class="status-pill active">In-Patient</span></td>
                    <td>
                        <button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Opening Patient File #PAT-9820', 'info')">
                            <i class="fas fa-eye"></i> Details
                        </button>
                    </td>
                </tr>

                <tr>
                    <td><strong>#PAT-9819</strong></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: #d1fae5; color: #059669; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">VR</div>
                            <div>
                                <strong>Vikram Rao</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">Blood: A-</div>
                            </div>
                        </div>
                    </td>
                    <td>28 Yrs / Male</td>
                    <td>Orthopedics</td>
                    <td>Dr. Vikram Seth</td>
                    <td>09 Aug 2026, 04:30 PM</td>
                    <td><span class="status-pill completed">Discharged</span></td>
                    <td>
                        <button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Opening Patient File #PAT-9819', 'info')">
                            <i class="fas fa-eye"></i> Details
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
