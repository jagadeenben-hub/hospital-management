<?php
$pageTitle = "Live Ambulance Booking & GPS Route Tracker";
$currentPage = "ambulance_tracking";
include __DIR__ . '/includes/header.php';
?>

<style>
    .map-container {
        width: 100%;
        height: 380px;
        background: #0f172a;
        border-radius: var(--radius-lg);
        position: relative;
        overflow: hidden;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-card);
    }

    .driver-call-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(12px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition-smooth);
    }

    .driver-call-modal.active {
        opacity: 1;
        visibility: visible;
    }

    .call-card {
        background: #0f172a;
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: var(--radius-lg);
        padding: 40px;
        width: 90%;
        max-width: 380px;
        text-align: center;
        color: white;
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    }

    .pulse-ring {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        animation: pulseRing 1.5s infinite;
    }

    @keyframes pulseRing {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5); }
        70% { box-shadow: 0 0 0 25px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
</style>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-location-crosshairs" style="color: var(--accent-rose);"></i> Live Ambulance Booking & Route Radar</h1>
        <p class="page-subtitle">Real-time GPS tracking from Aura Medical Center to Emergency Patient Location</p>
    </div>
    <span class="status-pill critical" style="font-size: 13px; padding: 8px 16px;">
        <i class="fas fa-circle" style="font-size: 8px;"></i> Live GPS Signal Active
    </span>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px; margin-bottom: 28px;">
    <!-- Booking Form Card -->
    <div class="card">
        <h3 class="card-title"><i class="fas fa-truck-medical" style="color: var(--primary);"></i> Book Emergency Ambulance</h3>
        <p class="card-subtitle">Dispatch nearest available ICU vehicle</p>

        <form onsubmit="event.preventDefault(); showToast('Ambulance #01 Dispatched & Live Tracking Active!', 'success');" style="margin-top: 18px;">
            <div class="form-group">
                <label>Patient Full Name</label>
                <input type="text" class="form-control" value="Suresh Kumar" required>
            </div>
            <div class="form-group">
                <label>Emergency Contact Phone</label>
                <input type="tel" class="form-control" value="+91 98765 43210" required>
            </div>
            <div class="form-group">
                <label>Pickup Location / Address</label>
                <input type="text" class="form-control" value="No. 42, Usman Road, T.Nagar, Chennai" required>
            </div>
            <div class="form-group">
                <label>Emergency Severity</label>
                <select class="form-control">
                    <option>ICU Critical (Cardiac / Stroke)</option>
                    <option>Trauma / Fracture Emergency</option>
                    <option>General Patient Transfer</option>
                </select>
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; background: var(--accent-rose); padding: 14px; margin-top: 10px;">
                <i class="fas fa-paper-plane"></i> Book & Dispatch Ambulance
            </button>
        </form>

        <!-- Driver Info Box -->
        <div style="margin-top: 24px; padding: 16px; background: var(--bg-app); border-radius: var(--radius-md); border: 1px solid var(--border-color);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                <img src="assets/images/doctor_male.jpg" style="width: 46px; height: 46px; border-radius: 50%; object-fit: cover; border: 2px solid var(--accent-emerald);" alt="Driver">
                <div>
                    <strong style="font-size: 14px;">M. Saravanan (Lead Driver)</strong>
                    <div style="font-size: 12px; color: var(--text-muted);"><i class="fas fa-star" style="color: #f59e0b;"></i> 4.9 Rating • 12 Yrs Exp</div>
                </div>
            </div>
            <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px;">
                <div><i class="fas fa-car"></i> Vehicle: <strong>TN-01-AM-9901 (ICU Van)</strong></div>
                <div><i class="fas fa-phone"></i> Direct: <strong>+91 98111 22233</strong></div>
            </div>
            <button class="btn-primary" style="width: 100%; justify-content: center; font-size: 13px;" onclick="openCallModal()">
                <i class="fas fa-phone"></i> Call Driver Now
            </button>
        </div>
    </div>

    <!-- Live Map Radar Card -->
    <div class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
        <div style="padding: 16px 24px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: var(--bg-card);">
            <div>
                <strong style="font-size: 15px;"><i class="fas fa-map-location-dot" style="color: var(--primary);"></i> Live Route GPS Tracker</strong>
                <div style="font-size: 12px; color: var(--text-muted);">Origin: Aura Hospital (Anna Salai) ➔ Destination: T.Nagar</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 11px; color: var(--text-muted);">ESTIMATED TIME OF ARRIVAL</div>
                <div style="font-family: 'Outfit', sans-serif; font-size: 24px; font-weight: 800; color: var(--accent-rose);">04:45 Mins</div>
            </div>
        </div>

        <div class="map-container">
            <canvas id="routeMapCanvas" style="width: 100%; height: 100%;"></canvas>
            <div style="position: absolute; bottom: 16px; left: 16px; background: rgba(15,23,42,0.85); backdrop-filter: blur(8px); padding: 10px 16px; border-radius: var(--radius-md); border: 1px solid rgba(255,255,255,0.1); color: white; font-size: 12px; display: flex; gap: 16px;">
                <div><i class="fas fa-hospital" style="color: #38bdf8;"></i> <strong>Aura Hospital</strong> (Base)</div>
                <div><i class="fas fa-location-dot" style="color: #f43f5e;"></i> <strong>Patient Location</strong> (T.Nagar)</div>
                <div><i class="fas fa-truck-medical" style="color: #10b981;"></i> <strong>Ambulance #01</strong> (En-Route)</div>
            </div>
        </div>
    </div>
</div>

<!-- Driver Call Modal -->
<div class="driver-call-modal" id="driverCallModal">
    <div class="call-card">
        <div class="pulse-ring">
            <img src="assets/images/doctor_male.jpg" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover;" alt="Driver">
        </div>
        <h3 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; margin-bottom: 4px;">Calling Driver...</h3>
        <p style="color: #94a3b8; font-size: 14px; margin-bottom: 24px;">M. Saravanan • +91 98111 22233</p>
        <button class="btn-primary" style="background: var(--accent-rose); width: 100%; justify-content: center; padding: 12px;" onclick="closeCallModal()">
            <i class="fas fa-phone-slash"></i> End Call
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('routeMapCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width * dpr;
    canvas.height = rect.height * dpr;
    ctx.scale(dpr, dpr);
    const w = rect.width;
    const h = rect.height;

    const hospital = { x: 120, y: h / 2 };
    const patient = { x: w - 120, y: h / 2 };
    let progress = 0;

    function drawMap() {
        ctx.fillStyle = '#0f172a';
        ctx.fillRect(0, 0, w, h);
        ctx.strokeStyle = '#1e293b';
        ctx.lineWidth = 1;
        for (let x = 0; x < w; x += 40) { ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, h); ctx.stroke(); }
        for (let y = 0; y < h; y += 40) { ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(w, y); ctx.stroke(); }

        ctx.beginPath();
        ctx.moveTo(hospital.x, hospital.y);
        const cp1x = hospital.x + (w - 240) / 2;
        const cp1y = hospital.y - 80;
        ctx.quadraticCurveTo(cp1x, cp1y, patient.x, patient.y);
        ctx.strokeStyle = 'rgba(56, 189, 248, 0.4)';
        ctx.lineWidth = 6;
        ctx.stroke();

        ctx.beginPath(); ctx.arc(hospital.x, hospital.y, 12, 0, Math.PI * 2); ctx.fillStyle = '#0284c7'; ctx.fill();
        ctx.beginPath(); ctx.arc(patient.x, patient.y, 12, 0, Math.PI * 2); ctx.fillStyle = '#f43f5e'; ctx.fill();

        progress = (progress + 0.003) % 1;
        const t = progress;
        const ambX = (1 - t) * (1 - t) * hospital.x + 2 * (1 - t) * t * cp1x + t * t * patient.x;
        const ambY = (1 - t) * (1 - t) * hospital.y + 2 * (1 - t) * t * cp1y + t * t * patient.y;

        ctx.beginPath(); ctx.arc(ambX, ambY, 14, 0, Math.PI * 2); ctx.fillStyle = '#10b981'; ctx.fill();
        requestAnimationFrame(drawMap);
    }
    drawMap();
});

function openCallModal() {
    document.getElementById('driverCallModal').classList.add('active');
    showToast('Dialing Driver M. Saravanan (+91 98111 22233)...', 'info');
}
function closeCallModal() {
    document.getElementById('driverCallModal').classList.remove('active');
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
