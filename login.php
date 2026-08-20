<?php
$pageTitle = "Login & Role Authentication";
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aura Healthcare Enterprise</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #0f172a, #090d16);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* Animated Glowing Spheres in Background */
        .bg-glow-1 {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(2, 132, 199, 0.4) 0%, rgba(0,0,0,0) 70%);
            top: -100px;
            left: -100px;
            animation: floatGlow 10s ease-in-out infinite alternate;
        }

        .bg-glow-2 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.3) 0%, rgba(0,0,0,0) 70%);
            bottom: -150px;
            right: -100px;
            animation: floatGlow 12s ease-in-out infinite alternate-reverse;
        }

        @keyframes floatGlow {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(60px, 40px) scale(1.15); }
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: var(--radius-lg);
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            color: white;
            z-index: 10;
        }
    </style>
</head>
<body>

<div class="bg-glow-1"></div>
<div class="bg-glow-2"></div>

<div class="login-card">
    <div style="text-align: center; margin-bottom: 28px;">
        <div class="brand-icon" style="margin: 0 auto 16px; width: 54px; height: 54px; font-size: 26px;">
            <i class="fas fa-heart-pulse"></i>
        </div>
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; font-weight: 800; letter-spacing: -0.5px;">AURA HEALTHCARE</h2>
        <p style="color: #94a3b8; font-size: 13px; margin-top: 4px;">Enterprise Medical Management Portal</p>
    </div>

    <!-- Role Selector Tabs -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 24px; background: rgba(255,255,255,0.05); padding: 4px; border-radius: var(--radius-md);">
        <button type="button" class="btn-primary" style="padding: 8px; font-size: 12px; justify-content: center;" id="roleAdmin" onclick="setRole('Admin')">Admin</button>
        <button type="button" class="btn-secondary" style="padding: 8px; font-size: 12px; text-align: center; background: transparent; color: #94a3b8; border: none;" id="roleDoctor" onclick="setRole('Doctor')">Doctor</button>
        <button type="button" class="btn-secondary" style="padding: 8px; font-size: 12px; text-align: center; background: transparent; color: #94a3b8; border: none;" id="rolePatient" onclick="setRole('Patient')">Patient</button>
    </div>

    <form onsubmit="event.preventDefault(); showToast('Authentication successful! Logging into Dashboard...', 'success'); setTimeout(() => { window.location.href = 'index.php'; }, 1200);">
        <div class="form-group">
            <label style="color: #cbd5e1;">Username / User ID</label>
            <div style="position: relative;">
                <i class="fas fa-user" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b;"></i>
                <input type="text" class="form-control" style="padding-left: 40px; background: rgba(255,255,255,0.05); color: white; border-color: rgba(255,255,255,0.15);" placeholder="Enter your username" value="admin" required>
            </div>
        </div>

        <div class="form-group">
            <label style="color: #cbd5e1;">Password</label>
            <div style="position: relative;">
                <i class="fas fa-lock" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b;"></i>
                <input type="password" class="form-control" style="padding-left: 40px; background: rgba(255,255,255,0.05); color: white; border-color: rgba(255,255,255,0.15);" placeholder="••••••••" value="admin123" required>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; font-size: 12px;">
            <label style="color: #94a3b8; cursor: pointer;">
                <input type="checkbox" checked style="accent-color: var(--primary);"> Remember credentials
            </label>
            <a href="#" style="color: var(--primary); text-decoration: none;" onclick="showToast('Password reset link sent to admin email', 'info')">Forgot Password?</a>
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 14px; font-size: 15px;">
            <i class="fas fa-right-to-bracket"></i> Sign In to System
        </button>
    </form>

    <div style="margin-top: 24px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 16px;">
        <i class="fas fa-shield-halved" style="color: var(--accent-emerald);"></i> 256-Bit SSL Encrypted Healthcare Portal
    </div>
</div>

<script src="script.js"></script>
<script>
function setRole(role) {
    showToast(`Role selected: ${role}`, 'info');
}
</script>
</body>
</html>
