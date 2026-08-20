<?php
$pageTitle = "Pathology & Lab Diagnostics";
$currentPage = "lab_reports";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-microscope" style="color: var(--accent-purple);"></i> Pathology & Radiology Diagnostics</h1>
        <p class="page-subtitle">Blood tests, CT/MRI radiology scans, cardiac lipid profiles, and biopsy results</p>
    </div>
    <button class="btn-primary" onclick="showToast('New Diagnostic Test Order Created', 'success')"><i class="fas fa-plus"></i> New Lab Order</button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Patient Name</th>
                    <th>Diagnostic Test</th>
                    <th>Ordered By</th>
                    <th>Sample Date</th>
                    <th>Result Summary</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#LAB-8810</strong></td>
                    <td><strong>Suresh Kumar (#PAT-9821)</strong></td>
                    <td>Troponin-I Cardiac Biomarker</td>
                    <td>Dr. Rajesh Kumar</td>
                    <td>10 Aug 2026</td>
                    <td><span style="color: var(--accent-rose); font-weight: 700;">Elevated (2.4 ng/mL)</span></td>
                    <td><span class="status-pill critical">Critical High</span></td>
                    <td><button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Downloading Lab PDF Report #LAB-8810...', 'info')"><i class="fas fa-file-pdf"></i> Download PDF</button></td>
                </tr>
                <tr>
                    <td><strong>#LAB-8809</strong></td>
                    <td><strong>Anita Patel (#PAT-9820)</strong></td>
                    <td>Brain MRI Scan (3 Tesla)</td>
                    <td>Dr. Ananya Roy</td>
                    <td>10 Aug 2026</td>
                    <td><span style="color: var(--accent-emerald); font-weight: 700;">No Lesions Detected</span></td>
                    <td><span class="status-pill completed">Normal</span></td>
                    <td><button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Downloading MRI DICOM Viewer File...', 'info')"><i class="fas fa-file-pdf"></i> View Scan</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
