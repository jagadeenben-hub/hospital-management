<?php
$pageTitle = "Ambulance GPS Fleet Dispatch";
$currentPage = "ambulance";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-truck-medical" style="color: var(--accent-rose);"></i> Emergency Ambulance GPS Fleet Dispatch</h1>
        <p class="page-subtitle">Real-time vehicle tracking, driver communications, and 108 emergency triage response</p>
    </div>
    <button class="btn-primary" style="background: var(--accent-rose);" onclick="showToast('SOS Dispatch Unit Triggered!', 'success')"><i class="fas fa-phone-volume"></i> Emergency SOS (108)</button>
</div>

<div class="dashboard-grid" style="grid-template-columns: repeat(3, 1fr);">
    <div class="card" style="border-left: 4px solid var(--accent-rose);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span style="font-weight: 700; font-size: 16px;">AMBULANCE #01 (ICU Van)</span>
            <span class="status-pill critical"><i class="fas fa-siren"></i> En-Route</span>
        </div>
        <div style="font-size: 13px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
            <div><i class="fas fa-car" style="width: 20px;"></i> Vehicle: TN-01-AM-9901</div>
            <div><i class="fas fa-user-ninja" style="width: 20px;"></i> Driver: M. Saravanan (+91 98111 22233)</div>
            <div><i class="fas fa-location-dot" style="width: 20px;"></i> Destination: Anna Nagar Sector 4</div>
            <div><i class="fas fa-stopwatch" style="width: 20px; color: var(--accent-rose);"></i> <strong>ETA: 6 Mins</strong></div>
        </div>
        <button class="btn-primary" style="width: 100%; margin-top: 16px; justify-content: center; background: var(--accent-rose);" onclick="showToast('Calling Driver M. Saravanan...', 'info')">
            <i class="fas fa-phone"></i> Call Driver
        </button>
    </div>

    <div class="card" style="border-left: 4px solid var(--accent-emerald);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span style="font-weight: 700; font-size: 16px;">AMBULANCE #02 (Basic Support)</span>
            <span class="status-pill available"><i class="fas fa-check"></i> Available at Base</span>
        </div>
        <div style="font-size: 13px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
            <div><i class="fas fa-car" style="width: 20px;"></i> Vehicle: TN-01-AM-9902</div>
            <div><i class="fas fa-user-ninja" style="width: 20px;"></i> Driver: K. Velu (+91 98111 22244)</div>
            <div><i class="fas fa-location-dot" style="width: 20px;"></i> Location: Main Gate Bay 2</div>
        </div>
        <button class="btn-primary" style="width: 100%; margin-top: 16px; justify-content: center;" onclick="showToast('Ambulance #02 Dispatched!', 'success')">
            <i class="fas fa-paper-plane"></i> Dispatch Now
        </button>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
