<?php
// includes/footer.php
?>
        </main> <!-- End .content-body -->

        <footer style="padding: 20px 32px; border-top: 1px solid var(--border-color); color: var(--text-muted); font-size: 13px; display: flex; justify-content: space-between; align-items: center; background: var(--bg-card);">
            <div>
                &copy; <?php echo date('Y'); ?> <strong>Aura Healthcare Systems</strong>. All Rights Reserved.
            </div>
            <div style="display: flex; gap: 16px;">
                <span class="status-pill available"><i class="fas fa-server"></i> System Online (v3.4)</span>
                <span style="color: var(--text-muted);"><i class="fas fa-shield-alt"></i> HIPAA Compliant</span>
            </div>
        </footer>
    </div> <!-- End .main-wrapper -->
</div> <!-- End .app-container -->

<!-- Reusable Quick Action Modal -->
<div class="modal-overlay" id="quickAppointmentModal">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3 class="card-title"><i class="fas fa-calendar-plus" style="color: var(--primary);"></i> Book New Appointment</h3>
                <p class="card-subtitle">Create a patient booking immediately in the system</p>
            </div>
            <button class="modal-close" onclick="closeModal('quickAppointmentModal')">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); showToast('Appointment scheduled successfully!', 'success'); closeModal('quickAppointmentModal');">
            <div class="form-group">
                <label>Patient Full Name</label>
                <input type="text" class="form-control" placeholder="e.g. Ramesh Kumar" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Attending Doctor</label>
                    <select class="form-control" required>
                        <option value="">Select Doctor...</option>
                        <option>Dr. Rajesh Kumar (Cardiology)</option>
                        <option>Dr. Ananya Roy (Neurology)</option>
                        <option>Dr. Vikram Seth (Orthopedics)</option>
                        <option>Dr. Priya Sharma (Pediatrics)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <select class="form-control" required>
                        <option>Cardiology</option>
                        <option>Neurology</option>
                        <option>Orthopedics</option>
                        <option>Emergency / ICU</option>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>Time Slot</label>
                    <input type="time" class="form-control" required value="10:30">
                </div>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                <button type="button" class="btn-secondary" onclick="closeModal('quickAppointmentModal')">Cancel</button>
                <button type="submit" class="btn-primary">Confirm & Book</button>
            </div>
        </form>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
