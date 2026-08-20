<?php
$pageTitle = "Patient Directory & Medical Records";
$currentPage = "patients";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Patient Management Directory</h1>
        <p class="page-subtitle">Manage medical histories, admission status, blood groups, and doctor assignments</p>
    </div>
    <button class="btn-primary" onclick="openModal('addPatientModal')">
        <i class="fas fa-user-plus"></i> Register New Patient
    </button>
</div>

<!-- Filters Bar -->
<div class="card" style="margin-bottom: 24px; padding: 16px 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; gap: 10px;">
            <button class="btn-primary" style="padding: 8px 16px; font-size: 13px;">All Patients (1,420)</button>
            <button class="btn-secondary" style="padding: 8px 16px; font-size: 13px;">In-Patients (340)</button>
            <button class="btn-secondary" style="padding: 8px 16px; font-size: 13px;">Out-Patients (980)</button>
            <button class="btn-secondary" style="padding: 8px 16px; font-size: 13px;">Emergency (100)</button>
        </div>
        <div style="display: flex; gap: 12px;">
            <select class="form-control" style="width: auto; padding: 8px 14px; font-size: 13px;">
                <option>Filter by Blood Group</option>
                <option>A positive (A+)</option>
                <option>B positive (B+)</option>
                <option>O positive (O+)</option>
                <option>AB positive (AB+)</option>
                <option>O negative (O-)</option>
            </select>
        </div>
    </div>
</div>

<!-- Patients Table Card -->
<div class="card">
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Patient ID</th>
                    <th>Full Name</th>
                    <th>Age / Gender</th>
                    <th>Contact Info</th>
                    <th>Blood Group</th>
                    <th>Condition / Diagnosis</th>
                    <th>Attending Doctor</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#PAT-9821</strong></td>
                    <td>
                        <strong>Suresh Kumar</strong>
                        <div style="font-size: 11px; color: var(--text-muted);">Admitted: 10 Aug 2026</div>
                    </td>
                    <td>45 Yrs / Male</td>
                    <td>
                        <div>+91 98765 43210</div>
                        <div style="font-size: 11px; color: var(--text-muted);">Chennai, TN</div>
                    </td>
                    <td><span class="status-pill" style="background: rgba(239, 68, 68, 0.1); color: #dc2626;">O Positive (O+)</span></td>
                    <td>Acute Angina / Chest Pain</td>
                    <td>Dr. Rajesh Kumar</td>
                    <td><span class="status-pill critical">Emergency</span></td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <button class="btn-secondary" style="padding: 6px 10px; font-size: 12px;" onclick="showToast('Loading EHR file for Suresh Kumar...', 'info')"><i class="fas fa-file-medical"></i> EHR</button>
                            <button class="btn-secondary" style="padding: 6px 10px; font-size: 12px; color: var(--accent-rose);" onclick="showToast('Discharge protocol initiated', 'info')"><i class="fas fa-arrow-right-from-bracket"></i></button>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td><strong>#PAT-9820</strong></td>
                    <td>
                        <strong>Anita Patel</strong>
                        <div style="font-size: 11px; color: var(--text-muted);">Admitted: 10 Aug 2026</div>
                    </td>
                    <td>32 Yrs / Female</td>
                    <td>
                        <div>+91 91234 56789</div>
                        <div style="font-size: 11px; color: var(--text-muted);">Coimbatore, TN</div>
                    </td>
                    <td><span class="status-pill" style="background: rgba(14, 165, 233, 0.1); color: #0284c7;">B Positive (B+)</span></td>
                    <td>Chronic Migraine & Neuralgia</td>
                    <td>Dr. Ananya Roy</td>
                    <td><span class="status-pill active">In-Patient</span></td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <button class="btn-secondary" style="padding: 6px 10px; font-size: 12px;" onclick="showToast('Loading EHR file for Anita Patel...', 'info')"><i class="fas fa-file-medical"></i> EHR</button>
                            <button class="btn-secondary" style="padding: 6px 10px; font-size: 12px; color: var(--accent-rose);" onclick="showToast('Discharge protocol initiated', 'info')"><i class="fas fa-arrow-right-from-bracket"></i></button>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td><strong>#PAT-9819</strong></td>
                    <td>
                        <strong>Vikram Rao</strong>
                        <div style="font-size: 11px; color: var(--text-muted);">Admitted: 09 Aug 2026</div>
                    </td>
                    <td>28 Yrs / Male</td>
                    <td>
                        <div>+91 99887 76655</div>
                        <div style="font-size: 11px; color: var(--text-muted);">Madurai, TN</div>
                    </td>
                    <td><span class="status-pill" style="background: rgba(16, 185, 129, 0.1); color: #059669;">A Negative (A-)</span></td>
                    <td>Ligament Fracture (Right Knee)</td>
                    <td>Dr. Vikram Seth</td>
                    <td><span class="status-pill completed">Discharged</span></td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <button class="btn-secondary" style="padding: 6px 10px; font-size: 12px;" onclick="showToast('Loading EHR file for Vikram Rao...', 'info')"><i class="fas fa-file-medical"></i> EHR</button>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td><strong>#PAT-9818</strong></td>
                    <td>
                        <strong>Meenakshi Sundaram</strong>
                        <div style="font-size: 11px; color: var(--text-muted);">Admitted: 08 Aug 2026</div>
                    </td>
                    <td>61 Yrs / Female</td>
                    <td>
                        <div>+91 97654 32109</div>
                        <div style="font-size: 11px; color: var(--text-muted);">Trichy, TN</div>
                    </td>
                    <td><span class="status-pill" style="background: rgba(139, 92, 246, 0.1); color: #7c3aed;">AB Positive (AB+)</span></td>
                    <td>Type-2 Diabetes Management</td>
                    <td>Dr. Priya Sharma</td>
                    <td><span class="status-pill active">In-Patient</span></td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <button class="btn-secondary" style="padding: 6px 10px; font-size: 12px;" onclick="showToast('Loading EHR file for Meenakshi S...', 'info')"><i class="fas fa-file-medical"></i> EHR</button>
                            <button class="btn-secondary" style="padding: 6px 10px; font-size: 12px; color: var(--accent-rose);" onclick="showToast('Discharge protocol initiated', 'info')"><i class="fas fa-arrow-right-from-bracket"></i></button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add New Patient -->
<div class="modal-overlay" id="addPatientModal">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3 class="card-title"><i class="fas fa-user-plus" style="color: var(--accent-emerald);"></i> Patient Registration</h3>
                <p class="card-subtitle">Enter official health details for admission</p>
            </div>
            <button class="modal-close" onclick="closeModal('addPatientModal')">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); showToast('New Patient registered successfully!', 'success'); closeModal('addPatientModal');">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Full Patient Name</label>
                    <input type="text" class="form-control" placeholder="e.g. K. Karthik" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" class="form-control" placeholder="+91 90000 00000" required>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Age</label>
                    <input type="number" class="form-control" placeholder="35" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select class="form-control" required>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Blood Group</label>
                    <select class="form-control" required>
                        <option>O Positive (O+)</option>
                        <option>A Positive (A+)</option>
                        <option>B Positive (B+)</option>
                        <option>AB Positive (AB+)</option>
                        <option>O Negative (O-)</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Primary Diagnosis / Complaints</label>
                <textarea class="form-control" rows="3" placeholder="Describe symptoms or reasons for admission..." required></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                <button type="button" class="btn-secondary" onclick="closeModal('addPatientModal')">Cancel</button>
                <button type="submit" class="btn-primary" style="background: var(--accent-emerald);">Register Patient</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
