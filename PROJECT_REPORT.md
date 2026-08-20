# Final Year Engineering Project Report
## AURA HEALTHCARE - Enterprise Hospital Management System (HMS)

---

### 📌 Project Synopsis & Abstract
**Aura Healthcare** is a web-based, real-time Enterprise Hospital Management System designed to streamline clinical operations, patient telemetry monitoring, electronic health records (EHR), inventory control, and financial invoicing. Built with a modular PHP architecture and high-performance Vanilla JavaScript/CSS styling, it offers seamless patient tracking from emergency admission to discharge.

---

### 🛠️ Technology Stack
- **Frontend Architecture**: HTML5, Vanilla CSS3 (Custom Design System, Glassmorphism, CSS Grid/Flexbox), Vanilla JavaScript (ES6+).
- **Backend Architecture**: PHP 8.x (Modular OOP Architecture, PDO Database Driver).
- **Database Management**: MySQL / MariaDB 8.0 (8 Relational Tables, Foreign Key Constraints, Indexed Queries).
- **Telemetry & Visuals**: HTML5 Canvas Realtime Electrocardiogram (ECG) Sweep Engine & Trend Analytics.

---

### 📐 System Architecture & Module Structure

```
                             [ User Browser / Client ]
                                        │
                         ┌──────────────┴──────────────┐
                         │   HTTP / HTTPS Request      │
                         ▼                             ▼
                 ┌───────────────┐             ┌───────────────┐
                 │  login.php    │             │  index.php    │
                 └───────┬───────┘             └───────┬───────┘
                         │                             │
                         ▼                             ▼
                 [ Authentication ]           [ Modular Engine ]
                         │                             │
        ┌────────────────┼────────────────┬────────────┴────────────────┐
        ▼                ▼                ▼                             ▼
┌──────────────┐ ┌──────────────┐ ┌──────────────┐             ┌──────────────┐
│ patients.php │ │  doctors.php │ │   vitals.php │             │  billing.php │
└───────┬──────┘ └───────┬──────┘ └───────┬──────┘             └───────┬──────┘
        │                │                │                            │
        └────────────────┴────────┬───────┴────────────────────────────┘
                                  │
                                  ▼
                       ┌──────────────────────┐
                       │  MySQL Database      │
                       │  (hospital_db)       │
                       └──────────────────────┘
```

---

### 📂 Database Schema (ER Diagram Overview)

1. **`users`**: Authentication table with bcrypt hashed passwords (`Admin`, `Doctor`, `Nurse`, `Patient`).
2. **`departments`**: Tracks wing bed capacity (`Cardiology`, `Neurology`, `ICU Emergency`).
3. **`doctors`**: Consultant roster, experience, consultation fees, and profile image paths.
4. **`patients`**: Inpatient & Outpatient EHR data, diagnoses, and assigned attending doctor IDs.
5. **`appointments`**: OPD consultation scheduling and status trackers (`In-Person` vs `Video Call`).
6. **`patient_vitals`**: Real-time heart rate (BPM), blood pressure, SpO2 %, and body temperature telemetry records.
7. **`pharmacy`**: Medicine stock levels, batch numbers, and automated low-stock reorder triggers.
8. **`billing`**: Financial transactions, TPA insurance claim settlements, and tax invoices.

---

### 🚀 Key Features for Demonstration
1. **Live Sweeping ECG Waveform Monitor**: Real-time canvas rendering simulating ICU bed telemetry.
2. **Dynamic Inpatient Trends Analytics**: Monthly admission trend chart drawn natively via Canvas context.
3. **Responsive Dark/Light Mode**: Instant theme switching stored in `localStorage`.
4. **Glassmorphic Login Portal**: Role-based authentication showcase screen.
5. **Search & Filter Engine**: Client-side instant keyword filter on tables.

---

### 👨‍💻 Project Submission Info
- **Project Title**: Aura Healthcare Enterprise HMS
- **Version**: 4.2 (Final Year Production Prototype)
- **Database Dump File**: `database.sql`
