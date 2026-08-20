<?php
$pageTitle = "ICU Patient Telemetry & Vitals Monitor";
$currentPage = "vitals";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-heart-pulse" style="color: var(--accent-rose);"></i> ICU Live Telemetry & Vitals Monitor</h1>
        <p class="page-subtitle">Real-time electrocardiogram (ECG), SpO2 oxygenation, and blood pressure telemetry</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <span class="status-pill active" style="font-size: 13px; padding: 8px 16px;">
            <i class="fas fa-satellite-dish" style="animation: pulse 1s infinite;"></i> Sensor Grid Connected (5 Beds)
        </span>
    </div>
</div>

<!-- Live Patient Telemetry Display -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 28px;">

    <!-- ECG Monitor Screen -->
    <div class="card" style="background: #050811; border: 1px solid #1e293b; color: #34d399; position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #1e293b; padding-bottom: 14px; margin-bottom: 16px;">
            <div>
                <span style="font-size: 12px; color: #64748b; text-transform: uppercase; font-weight: 700;">BED #01 - ICU TRAUMA WING</span>
                <h3 style="font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 700; color: #ffffff;">Suresh Kumar (#PAT-9821)</h3>
            </div>
            <div style="text-align: right;">
                <span class="status-pill critical" style="font-size: 11px;">ICU Critical Care</span>
                <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">Attending: Dr. Rajesh Kumar</div>
            </div>
        </div>

        <!-- Live ECG Canvas Waveform -->
        <div style="width: 100%; height: 240px; position: relative; background: radial-gradient(circle, rgba(16,185,129,0.05) 0%, rgba(5,8,17,1) 100%); border-radius: var(--radius-md); overflow: hidden; border: 1px solid rgba(16,185,129,0.2);">
            <canvas id="ecgCanvas" style="width: 100%; height: 100%;"></canvas>
            <div style="position: absolute; top: 12px; left: 16px; font-size: 12px; color: #10b981; font-weight: 700; font-family: monospace;">
                ECG LEAD II • 25mm/s • 10mm/mV
            </div>
        </div>

        <!-- Realtime Digital Gauge Indicators -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 20px;">
            <div style="background: rgba(15, 23, 42, 0.8); border: 1px solid #1e293b; border-radius: var(--radius-md); padding: 14px; text-align: center;">
                <div style="font-size: 11px; color: #64748b; font-weight: 700;">HEART RATE</div>
                <div style="font-family: 'Outfit', sans-serif; font-size: 32px; font-weight: 800; color: #10b981;" id="liveBpmVal">98</div>
                <div style="font-size: 11px; color: #10b981;">BPM (Normal)</div>
            </div>

            <div style="background: rgba(15, 23, 42, 0.8); border: 1px solid #1e293b; border-radius: var(--radius-md); padding: 14px; text-align: center;">
                <div style="font-size: 11px; color: #64748b; font-weight: 700;">BLOOD PRESSURE</div>
                <div style="font-family: 'Outfit', sans-serif; font-size: 26px; font-weight: 800; color: #38bdf8; margin-top: 4px;">138/92</div>
                <div style="font-size: 11px; color: #38bdf8;">mmHg (Systolic)</div>
            </div>

            <div style="background: rgba(15, 23, 42, 0.8); border: 1px solid #1e293b; border-radius: var(--radius-md); padding: 14px; text-align: center;">
                <div style="font-size: 11px; color: #64748b; font-weight: 700;">SpO2 OXYGEN</div>
                <div style="font-family: 'Outfit', sans-serif; font-size: 32px; font-weight: 800; color: #a855f7;">96%</div>
                <div style="font-size: 11px; color: #a855f7;">Optimal Saturation</div>
            </div>

            <div style="background: rgba(15, 23, 42, 0.8); border: 1px solid #1e293b; border-radius: var(--radius-md); padding: 14px; text-align: center;">
                <div style="font-size: 11px; color: #64748b; font-weight: 700;">TEMP</div>
                <div style="font-family: 'Outfit', sans-serif; font-size: 32px; font-weight: 800; color: #f59e0b;">98.6°</div>
                <div style="font-size: 11px; color: #f59e0b;">Fahrenheit</div>
            </div>
        </div>
    </div>

    <!-- Active Monitored ICU Beds List -->
    <div class="card">
        <h3 class="card-title"><i class="fas fa-bed-pulse" style="color: var(--accent-teal);"></i> ICU Bed Roster</h3>
        <p class="card-subtitle">Active telemetry sensors</p>

        <div style="display: flex; flex-direction: column; gap: 14px; margin-top: 16px;">
            <div style="padding: 12px; border-radius: var(--radius-md); background: rgba(2,132,199,0.08); border-left: 4px solid var(--primary); cursor: pointer;">
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 14px;">
                    <span>BED 01: Suresh Kumar</span>
                    <span class="status-pill critical" style="font-size: 10px;">Monitoring</span>
                </div>
                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Cardiology • HR: 98 BPM</div>
            </div>

            <div style="padding: 12px; border-radius: var(--radius-md); background: var(--bg-app); border: 1px solid var(--border-color); cursor: pointer;" onclick="showToast('Switching telemetry to BED 02...', 'info')">
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 14px;">
                    <span>BED 02: Anita Patel</span>
                    <span class="status-pill active" style="font-size: 10px;">Stable</span>
                </div>
                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Neurology • HR: 74 BPM</div>
            </div>

            <div style="padding: 12px; border-radius: var(--radius-md); background: var(--bg-app); border: 1px solid var(--border-color); cursor: pointer;" onclick="showToast('Switching telemetry to BED 03...', 'info')">
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 14px;">
                    <span>BED 03: Meenakshi S</span>
                    <span class="status-pill active" style="font-size: 10px;">Stable</span>
                </div>
                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">General ICU • HR: 82 BPM</div>
            </div>
        </div>
    </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
