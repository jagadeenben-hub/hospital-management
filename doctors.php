<?php
$pageTitle = "Doctors Directory";
$currentPage = "doctors";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Medical Specialists & Consultants</h1>
        <p class="page-subtitle">Roster of senior surgeons, department heads, and attending physicians</p>
    </div>
    <button class="btn-primary" onclick="showToast('Add Doctor Portal feature coming soon!', 'info')">
        <i class="fas fa-plus"></i> Add New Doctor
    </button>
</div>

<!-- Department Filter Pills -->
<div style="display: flex; gap: 12px; margin-bottom: 28px; overflow-x: auto; padding-bottom: 8px;">
    <button class="btn-primary" style="padding: 8px 20px; font-size: 13px;">All Specialties (86)</button>
    <button class="btn-secondary" style="padding: 8px 20px; font-size: 13px;">Cardiology (12)</button>
    <button class="btn-secondary" style="padding: 8px 20px; font-size: 13px;">Neurology (8)</button>
    <button class="btn-secondary" style="padding: 8px 20px; font-size: 13px;">Orthopedics (15)</button>
    <button class="btn-secondary" style="padding: 8px 20px; font-size: 13px;">Pediatrics (10)</button>
    <button class="btn-secondary" style="padding: 8px 20px; font-size: 13px;">General Surgery (14)</button>
</div>

<!-- Doctors Grid Showcase -->
<div class="doctors-grid">

    <!-- Doctor Card 1 -->
    <div class="doctor-card">
        <div class="doctor-img-box">
            <img src="assets/images/doctor_male.jpg" alt="Dr. Rajesh Kumar">
            <span class="status-pill available" style="position: absolute; top: 12px; right: 12px; font-size: 11px;">
                <i class="fas fa-circle" style="font-size: 8px;"></i> Available Today
            </span>
        </div>
        <div class="doctor-body">
            <div class="doctor-name">Dr. Rajesh Kumar, MD</div>
            <div class="doctor-specialty"><i class="fas fa-heart-pulse"></i> Senior Cardiologist</div>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
                18+ years experience in interventional cardiology and cardiovascular surgeries.
            </p>
            <div class="doctor-meta">
                <span><i class="fas fa-clock" style="color: var(--primary);"></i> 09:00 AM - 02:00 PM</span>
                <span style="font-weight: 700; color: #f59e0b;"><i class="fas fa-star"></i> 4.9 (120 reviews)</span>
            </div>
            <button class="btn-primary" style="width: 100%; margin-top: 16px; justify-content: center;" onclick="openModal('quickAppointmentModal')">
                <i class="fas fa-calendar-check"></i> Book Consultation
            </button>
        </div>
    </div>

    <!-- Doctor Card 2 -->
    <div class="doctor-card">
        <div class="doctor-img-box">
            <img src="assets/images/doctor_female.jpg" alt="Dr. Ananya Roy">
            <span class="status-pill available" style="position: absolute; top: 12px; right: 12px; font-size: 11px;">
                <i class="fas fa-circle" style="font-size: 8px;"></i> In Surgery
            </span>
        </div>
        <div class="doctor-body">
            <div class="doctor-name">Dr. Ananya Roy, DM</div>
            <div class="doctor-specialty"><i class="fas fa-brain"></i> Chief Neurosurgeon</div>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
                Specialist in cerebrovascular disorders, brain tumor resections, and spine surgery.
            </p>
            <div class="doctor-meta">
                <span><i class="fas fa-clock" style="color: var(--primary);"></i> 11:00 AM - 04:00 PM</span>
                <span style="font-weight: 700; color: #f59e0b;"><i class="fas fa-star"></i> 4.95 (210 reviews)</span>
            </div>
            <button class="btn-primary" style="width: 100%; margin-top: 16px; justify-content: center;" onclick="openModal('quickAppointmentModal')">
                <i class="fas fa-calendar-check"></i> Book Consultation
            </button>
        </div>
    </div>

    <!-- Doctor Card 3 -->
    <div class="doctor-card">
        <div class="doctor-img-box">
            <img src="assets/images/doctor_male.jpg" alt="Dr. Vikram Seth" style="filter: hue-rotate(90deg);">
            <span class="status-pill pending" style="position: absolute; top: 12px; right: 12px; font-size: 11px;">
                <i class="fas fa-clock"></i> Next Shift 2 PM
            </span>
        </div>
        <div class="doctor-body">
            <div class="doctor-name">Dr. Vikram Seth, MS</div>
            <div class="doctor-specialty"><i class="fas fa-bone"></i> Orthopedic Specialist</div>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
                Expert in joint replacement surgery, trauma management, and sports rehabilitation.
            </p>
            <div class="doctor-meta">
                <span><i class="fas fa-clock" style="color: var(--primary);"></i> 02:00 PM - 08:00 PM</span>
                <span style="font-weight: 700; color: #f59e0b;"><i class="fas fa-star"></i> 4.8 (95 reviews)</span>
            </div>
            <button class="btn-primary" style="width: 100%; margin-top: 16px; justify-content: center;" onclick="openModal('quickAppointmentModal')">
                <i class="fas fa-calendar-check"></i> Book Consultation
            </button>
        </div>
    </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
