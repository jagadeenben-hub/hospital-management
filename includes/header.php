<?php
// includes/header.php
if (!isset($pageTitle)) {
    $pageTitle = "Hospital Management System";
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Aura Healthcare</title>

    <!-- FontAwesome Icons & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="app-container">
    <!-- Include Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- Main Content Shell -->
    <div class="main-wrapper">
        <!-- Top Navigation Header -->
        <header class="top-header">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="tableSearchInput" placeholder="Search patients, doctors, records, invoices...">
            </div>

            <div class="header-actions">
                <button class="icon-btn" id="themeToggleBtn" title="Toggle Dark/Light Mode">
                    <i class="fas fa-moon"></i>
                </button>

                <button class="icon-btn" onclick="showToast('You have 3 unread emergency notifications!', 'info')" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="notification-dot"></span>
                </button>

                <div style="height: 24px; width: 1px; background: var(--border-color); margin: 0 4px;"></div>

                <button class="btn-primary" onclick="openModal('quickAppointmentModal')">
                    <i class="fas fa-plus-circle"></i> Quick Action
                </button>
            </div>
        </header>

        <!-- Main Body Workspace -->
        <main class="content-body">
