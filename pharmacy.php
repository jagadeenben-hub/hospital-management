<?php
$pageTitle = "Pharmacy Stock & Prescriptions";
$currentPage = "pharmacy";
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Pharmacy Inventory & Prescriptions</h1>
        <p class="page-subtitle">Track medicine stocks, expiry dates, re-orders, and patient prescriptions</p>
    </div>
    <button class="btn-primary" onclick="showToast('Medicine Reorder requisition generated!', 'success')">
        <i class="fas fa-boxes-packing"></i> Order Stock Refill
    </button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Medicine Code</th>
                    <th>Medicine Name</th>
                    <th>Category</th>
                    <th>Batch #</th>
                    <th>Stock Available</th>
                    <th>Expiry Date</th>
                    <th>Unit Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#MED-401</strong></td>
                    <td><strong>Paracetamol 650mg</strong></td>
                    <td>Analgesic / Antipyretic</td>
                    <td>BT-2026-X9</td>
                    <td>4,500 Tablets</td>
                    <td>12 / 2028</td>
                    <td>₹2.50</td>
                    <td><span class="status-pill available">In Stock</span></td>
                    <td><button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Stock level updated for Paracetamol', 'info')">Update</button></td>
                </tr>

                <tr>
                    <td><strong>#MED-402</strong></td>
                    <td><strong>Amoxicillin 500mg (Antibiotic)</strong></td>
                    <td>Antibiotic Capsule</td>
                    <td>BT-2026-Y4</td>
                    <td>120 Capsules</td>
                    <td>10 / 2026</td>
                    <td>₹14.00</td>
                    <td><span class="status-pill pending">Low Stock</span></td>
                    <td><button class="btn-primary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Reorder request placed for Amoxicillin', 'success')">Reorder</button></td>
                </tr>

                <tr>
                    <td><strong>#MED-403</strong></td>
                    <td><strong>Atorvastatin 10mg</strong></td>
                    <td>Cardiovascular</td>
                    <td>BT-2025-Z2</td>
                    <td>1,200 Tablets</td>
                    <td>08 / 2027</td>
                    <td>₹8.50</td>
                    <td><span class="status-pill available">In Stock</span></td>
                    <td><button class="btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="showToast('Stock level updated for Atorvastatin', 'info')">Update</button></td>
                </tr>

                <tr>
                    <td><strong>#MED-404</strong></td>
                    <td><strong>Insulin Glargine Pen (100IU/ml)</strong></td>
                    <td>Endocrinology</td>
                    <td>BT-2026-P1</td>
                    <td>15 Units</td>
                    <td>09 / 2026</td>
                    <td>₹450.00</td>
                    <td><span class="status-pill critical">Critical Low</span></td>
                    <td><button class="btn-primary" style="padding: 6px 12px; font-size: 12px; background: var(--accent-rose);" onclick="showToast('Emergency Refill Alert Sent to Vendor!', 'success')">Emergency Order</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
