<?php
$pageTitle = "Departments & Bed Management";
$currentPage = "departments";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Hospital Departments & Infrastructure</h1>
        <p class="page-subtitle">Bed capacity, wing supervisors, emergency units, and occupancy analytics</p>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: repeat(3, 1fr);">

    <!-- Department Card 1 -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
            <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                <i class="fas fa-heart-pulse"></i>
            </div>
            <span class="status-pill active">Operational</span>
        </div>
        <h3 class="card-title">Cardiology Department</h3>
        <p class="card-subtitle">Head: Dr. Rajesh Kumar</p>

        <div style="margin: 20px 0;">
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                <span>Bed Occupancy Rate</span>
                <strong>32 / 40 Beds (80%)</strong>
            </div>
            <div style="width: 100%; height: 8px; background: var(--border-color); border-radius: 99px; overflow: hidden;">
                <div style="width: 80%; height: 100%; background: #0284c7;"></div>
            </div>
        </div>

        <div style="font-size: 13px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
            <div><i class="fas fa-user-md" style="width: 20px;"></i> 12 Specialist Cardiologists</div>
            <div><i class="fas fa-bed" style="width: 20px;"></i> 8 ICU Beds Reserved</div>
            <div><i class="fas fa-phone" style="width: 20px;"></i> Ext: #401</div>
        </div>
    </div>

    <!-- Department Card 2 -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
            <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background: #f3e8ff; color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                <i class="fas fa-brain"></i>
            </div>
            <span class="status-pill active">Operational</span>
        </div>
        <h3 class="card-title">Neurology & Neurosurgery</h3>
        <p class="card-subtitle">Head: Dr. Ananya Roy</p>

        <div style="margin: 20px 0;">
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                <span>Bed Occupancy Rate</span>
                <strong>22 / 25 Beds (88%)</strong>
            </div>
            <div style="width: 100%; height: 8px; background: var(--border-color); border-radius: 99px; overflow: hidden;">
                <div style="width: 88%; height: 100%; background: #8b5cf6;"></div>
            </div>
        </div>

        <div style="font-size: 13px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
            <div><i class="fas fa-user-md" style="width: 20px;"></i> 8 Neurosurgerons</div>
            <div><i class="fas fa-bed" style="width: 20px;"></i> 5 Trauma Beds</div>
            <div><i class="fas fa-phone" style="width: 20px;"></i> Ext: #402</div>
        </div>
    </div>

    <!-- Department Card 3 -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
            <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background: #ffe4e6; color: #f43f5e; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                <i class="fas fa-truck-medical"></i>
            </div>
            <span class="status-pill critical">High Alert</span>
        </div>
        <h3 class="card-title">Emergency & ICU Trauma</h3>
        <p class="card-subtitle">Head: Dr. S. Nambiar</p>

        <div style="margin: 20px 0;">
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                <span>Bed Occupancy Rate</span>
                <strong style="color: var(--accent-rose);">18 / 20 Beds (90%)</strong>
            </div>
            <div style="width: 100%; height: 8px; background: var(--border-color); border-radius: 99px; overflow: hidden;">
                <div style="width: 90%; height: 100%; background: #f43f5e;"></div>
            </div>
        </div>

        <div style="font-size: 13px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
            <div><i class="fas fa-user-md" style="width: 20px;"></i> 15 Triage Physicians</div>
            <div><i class="fas fa-ambulance" style="width: 20px;"></i> 6 Fleet Ambulances Active</div>
            <div><i class="fas fa-phone" style="width: 20px;"></i> Hotline: 108 / #911</div>
        </div>
    </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
