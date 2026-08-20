<?php
$pageTitle = "Billing & Financial Invoices";
$currentPage = "billing";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Hospital Billing & Invoices</h1>
        <p class="page-subtitle">Insurance claims, inpatient discharge billing, and OPD transactions</p>
    </div>
    <button class="btn-primary" onclick="showToast('New Invoice Generator opened', 'info')">
        <i class="fas fa-file-invoice"></i> Generate Invoice
    </button>
</div>

<!-- Revenue KPI Row -->
<div class="dashboard-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
    <div class="stat-card" style="--card-accent: #10b981; --icon-bg: #d1fae5; --icon-color: #10b981;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-sack-dollar"></i></div>
            <span class="stat-badge badge-up">+14% Growth</span>
        </div>
        <div class="stat-value">₹14.8L</div>
        <div class="stat-label">Total Monthly Revenue</div>
    </div>

    <div class="stat-card" style="--card-accent: #0284c7; --icon-bg: #e0f2fe; --icon-color: #0284c7;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-shield-halved"></i></div>
            <span class="stat-badge badge-up">Star Health / TPA</span>
        </div>
        <div class="stat-value">₹9.2L</div>
        <div class="stat-label">Insurance Claims Settled</div>
    </div>

    <div class="stat-card" style="--card-accent: #f59e0b; --icon-bg: #fef3c7; --icon-color: #f59e0b;">
        <div class="stat-header">
            <div class="stat-icon"><i class="fas fa-receipt"></i></div>
            <span class="stat-badge badge-down">14 Invoices</span>
        </div>
        <div class="stat-value">₹1.4L</div>
        <div class="stat-label">Pending Payments Due</div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Invoice ID</th>
                    <th>Patient Name</th>
                    <th>Billing Type</th>
                    <th>Billing Date</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                    <th>Print Invoice</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#INV-2026-901</strong></td>
                    <td><strong>Suresh Kumar (#PAT-9821)</strong></td>
                    <td>Emergency ICU + Surgery</td>
                    <td>10 Aug 2026</td>
                    <td><strong>₹85,400.00</strong></td>
                    <td>Insurance (Star Health)</td>
                    <td><span class="status-pill completed">Paid & Verified</span></td>
                    <td>
                        <button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Printing Tax Invoice #INV-2026-901...', 'info')">
                            <i class="fas fa-print"></i> PDF
                        </button>
                    </td>
                </tr>

                <tr>
                    <td><strong>#INV-2026-900</strong></td>
                    <td><strong>Anita Patel (#PAT-9820)</strong></td>
                    <td>OPD Consultation + MRI</td>
                    <td>10 Aug 2026</td>
                    <td><strong>₹12,500.00</strong></td>
                    <td>UPI / GPay</td>
                    <td><span class="status-pill completed">Paid</span></td>
                    <td>
                        <button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Printing Tax Invoice #INV-2026-900...', 'info')">
                            <i class="fas fa-print"></i> PDF
                        </button>
                    </td>
                </tr>

                <tr>
                    <td><strong>#INV-2026-899</strong></td>
                    <td><strong>Vikram Rao (#PAT-9819)</strong></td>
                    <td>Orthopedic Surgery Discharge</td>
                    <td>09 Aug 2026</td>
                    <td><strong>₹42,000.00</strong></td>
                    <td>Pending (Cash on Discharge)</td>
                    <td><span class="status-pill pending">Pending Clearance</span></td>
                    <td>
                        <button class="btn-primary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Payment Reminder SMS sent to Patient', 'success')">
                            <i class="fas fa-paper-plane"></i> Send Link
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
