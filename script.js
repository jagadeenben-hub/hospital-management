/* ==========================================================================
   AURA HEALTHCARE - Enterprise Telemetry, Audio Synth & Dynamic Engine
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  initThemeToggle();
  initCanvasCharts();
  initLiveECGMonitor();
  initTableSearch();
  initCounterAnimations();
});

/* Web Audio Synthesizer Engine (No external sound files required) */
const AudioSynth = {
  ctx: null,
  init() {
    if (!this.ctx) {
      const AudioCtx = window.AudioContext || window.webkitAudioContext;
      if (AudioCtx) this.ctx = new AudioCtx();
    }
  },
  playBeep(freq = 880, duration = 0.1, type = 'sine') {
    this.init();
    if (!this.ctx) return;
    try {
      const osc = this.ctx.createOscillator();
      const gain = this.ctx.createGain();
      osc.type = type;
      osc.frequency.value = freq;
      gain.gain.setValueAtTime(0.08, this.ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + duration);
      osc.connect(gain);
      gain.connect(this.ctx.destination);
      osc.start();
      osc.stop(this.ctx.currentTime + duration);
    } catch(e) {}
  },
  playHeartbeat() {
    this.playBeep(120, 0.08, 'triangle');
    setTimeout(() => this.playBeep(160, 0.06, 'triangle'), 100);
  },
  playEmergencySiren() {
    this.playBeep(880, 0.2, 'sawtooth');
    setTimeout(() => this.playBeep(660, 0.2, 'sawtooth'), 200);
  }
};

/* 1. Theme Toggle (Dark / Light) */
function initThemeToggle() {
  const themeBtn = document.getElementById('themeToggleBtn');
  if (!themeBtn) return;

  const currentTheme = localStorage.getItem('aura_theme') || 'light';
  document.documentElement.setAttribute('data-theme', currentTheme);
  updateThemeIcon(themeBtn, currentTheme);

  themeBtn.addEventListener('click', () => {
    const activeTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('aura_theme', newTheme);
    updateThemeIcon(themeBtn, newTheme);
    AudioSynth.playBeep(520, 0.05);
    showToast(`Switched to ${newTheme} mode!`, 'info');
    initCanvasCharts();
  });
}

function updateThemeIcon(btn, theme) {
  const icon = btn.querySelector('i');
  if (icon) {
    icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
  }
}

/* 2. Custom Canvas Chart Rendering */
function initCanvasCharts() {
  const canvas = document.getElementById('patientTrendChart');
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  const dpr = window.devicePixelRatio || 1;
  const rect = canvas.getBoundingClientRect();
  canvas.width = rect.width * dpr;
  canvas.height = rect.height * dpr;
  ctx.scale(dpr, dpr);

  const width = rect.width;
  const height = rect.height;
  const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
  const gridColor = isDark ? '#1e293b' : '#f1f5f9';
  const textColor = isDark ? '#94a3b8' : '#64748b';

  const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const data = [420, 580, 710, 640, 890, 950, 1100, 1050, 1280, 1340, 1420, 1580];

  ctx.clearRect(0, 0, width, height);

  const paddingLeft = 45;
  const paddingBottom = 30;
  const chartW = width - paddingLeft - 20;
  const chartH = height - paddingBottom - 20;

  const maxVal = 2000;
  const steps = 4;

  ctx.strokeStyle = gridColor;
  ctx.lineWidth = 1;
  ctx.font = '11px "Plus Jakarta Sans", sans-serif';
  ctx.fillStyle = textColor;

  for (let i = 0; i <= steps; i++) {
    const y = 20 + (chartH / steps) * i;
    const val = maxVal - (maxVal / steps) * i;
    ctx.beginPath();
    ctx.moveTo(paddingLeft, y);
    ctx.lineTo(width - 15, y);
    ctx.stroke();
    ctx.fillText(val.toString(), 10, y + 4);
  }

  const points = data.map((val, idx) => {
    const x = paddingLeft + (chartW / (labels.length - 1)) * idx;
    const y = 20 + chartH - (val / maxVal) * chartH;
    return { x, y };
  });

  const gradient = ctx.createLinearGradient(0, 20, 0, height - paddingBottom);
  gradient.addColorStop(0, 'rgba(2, 132, 199, 0.35)');
  gradient.addColorStop(1, 'rgba(2, 132, 199, 0.00)');

  ctx.beginPath();
  ctx.moveTo(points[0].x, height - paddingBottom);
  points.forEach(p => ctx.lineTo(p.x, p.y));
  ctx.lineTo(points[points.length - 1].x, height - paddingBottom);
  ctx.closePath();
  ctx.fillStyle = gradient;
  ctx.fill();

  ctx.beginPath();
  ctx.moveTo(points[0].x, points[0].y);
  points.forEach(p => ctx.lineTo(p.x, p.y));
  ctx.strokeStyle = '#0284c7';
  ctx.lineWidth = 3;
  ctx.stroke();

  points.forEach((p, idx) => {
    ctx.beginPath();
    ctx.arc(p.x, p.y, 5, 0, Math.PI * 2);
    ctx.fillStyle = '#ffffff';
    ctx.fill();
    ctx.strokeStyle = '#0284c7';
    ctx.lineWidth = 2.5;
    ctx.stroke();
    ctx.fillStyle = textColor;
    ctx.fillText(labels[idx], p.x - 10, height - 8);
  });
}

/* 3. Realtime ECG Monitor Waveform Simulator with Heartbeat Beep Sound */
function initLiveECGMonitor() {
  const canvas = document.getElementById('ecgCanvas');
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  const dpr = window.devicePixelRatio || 1;
  const rect = canvas.getBoundingClientRect();
  canvas.width = rect.width * dpr;
  canvas.height = rect.height * dpr;
  ctx.scale(dpr, dpr);

  const w = rect.width;
  const h = rect.height;
  const midY = h / 2;

  let x = 0;
  const step = 2;
  const buffer = [];

  for (let i = 0; i < w; i += step) {
    buffer.push(midY);
  }

  function generateECGPoint(pos) {
    const cycle = pos % 120;
    if (cycle === 55) AudioSynth.playHeartbeat(); // Play heartbeat audio on R-spike
    if (cycle > 40 && cycle < 45) return midY - 12;
    if (cycle > 50 && cycle < 53) return midY + 18;
    if (cycle > 53 && cycle < 58) return midY - 70;
    if (cycle > 58 && cycle < 63) return midY + 30;
    if (cycle > 75 && cycle < 85) return midY - 20;
    return midY + (Math.random() * 2 - 1);
  }

  function drawECG() {
    x = (x + step) % w;
    const idx = Math.floor(x / step);
    buffer[idx] = generateECGPoint(x);

    ctx.fillStyle = '#050811';
    ctx.fillRect(0, 0, w, h);

    ctx.strokeStyle = 'rgba(16, 185, 129, 0.1)';
    ctx.lineWidth = 1;
    for (let gx = 0; gx < w; gx += 20) {
      ctx.beginPath(); ctx.moveTo(gx, 0); ctx.lineTo(gx, h); ctx.stroke();
    }
    for (let gy = 0; gy < h; gy += 20) {
      ctx.beginPath(); ctx.moveTo(0, gy); ctx.lineTo(w, gy); ctx.stroke();
    }

    ctx.beginPath();
    ctx.strokeStyle = '#10b981';
    ctx.lineWidth = 2.5;

    for (let i = 0; i < buffer.length; i++) {
      const px = i * step;
      const py = buffer[i];
      if (i === 0) ctx.moveTo(px, py);
      else ctx.lineTo(px, py);
    }
    ctx.stroke();

    ctx.fillStyle = '#10b981';
    ctx.shadowBlur = 12;
    ctx.shadowColor = '#10b981';
    ctx.beginPath();
    ctx.arc(x, buffer[idx], 4, 0, Math.PI * 2);
    ctx.fill();
    ctx.shadowBlur = 0;

    requestAnimationFrame(drawECG);
  }

  drawECG();
}

/* 4. Live Table Filter / Search */
function initTableSearch() {
  const searchInput = document.getElementById('tableSearchInput');
  if (!searchInput) return;

  searchInput.addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase().trim();
    const rows = document.querySelectorAll('.custom-table tbody tr');

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      if (text.includes(query)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });
}

/* 5. Counter Animation for Metrics */
function initCounterAnimations() {
  const counters = document.querySelectorAll('.counter-val');
  counters.forEach(counter => {
    const target = parseInt(counter.getAttribute('data-target') || counter.innerText);
    let count = 0;
    const speed = Math.ceil(target / 40);

    const updateCount = () => {
      count += speed;
      if (count >= target) {
        counter.innerText = target.toLocaleString();
      } else {
        counter.innerText = count.toLocaleString();
        requestAnimationFrame(updateCount);
      }
    };
    updateCount();
  });
}

/* 6. Modal Controls */
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) modal.classList.add('active');
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) modal.classList.remove('active');
}

/* 7. Dynamic Toast Alerts */
function showToast(message, type = 'success') {
  AudioSynth.playBeep(type === 'success' ? 784 : 440, 0.08);

  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = 'toast';
  const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-info-circle';
  toast.innerHTML = `<i class="fas ${iconClass}"></i> <span>${message}</span>`;
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100%)';
    setTimeout(() => toast.remove(), 300);
  }, 3500);
}
