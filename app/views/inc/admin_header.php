<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — PowerGym GMS</title>
    <meta name="description" content="PowerGym Gym Management System Admin Dashboard">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ========= BASE ========= */
        *, *::before, *::after {
            box-sizing: border-box;
            border-radius: 0 !important;
        }
        /* Apply font only to body — NOT to ::before/::after so Font Awesome icons work */
        body, body input, body select, body textarea, body button {
            font-family: 'Inter', sans-serif;
        }

        html, body {
            margin: 0; padding: 0;
            height: 100%;
            background: #eef4ee;
            overflow: hidden; /* prevent double scrollbars */
        }

        /* ========= LAYOUT SHELL ========= */
        #gms-shell {
            display: flex;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
        }

        /* ========= SIDEBAR ========= */
        #admin-sidebar {
            width: 230px;
            min-width: 230px;
            background: #1a3a1a;
            border-right: 2px solid #2d5a2d;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
            flex-shrink: 0;
            transition: width 0.25s ease, min-width 0.25s ease, transform 0.25s ease;
            position: relative;
            z-index: 200;
        }

        /* sidebar logo */
        .sidebar-logo {
            background: #0f240f;
            border-bottom: 2px solid #2d5a2d;
            padding: 14px 18px;
            flex-shrink: 0;
        }
        .sidebar-logo .logo-text {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #fff;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .sidebar-logo .logo-accent { color: #4caf50; }
        .sidebar-logo .logo-sub {
            font-size: 9px;
            color: #66bb6a;
            margin-top: 2px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* sidebar nav scroll area */
        .sidebar-nav-scroll {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar-nav-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-nav-scroll::-webkit-scrollbar-track { background: #1a3a1a; }
        .sidebar-nav-scroll::-webkit-scrollbar-thumb { background: #2d5a2d; }

        .sidebar-section-label {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #4caf50;
            text-transform: uppercase;
            padding: 14px 16px 5px;
            opacity: 0.65;
        }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            color: #a5d6a7;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border-left: 3px solid transparent;
            border-bottom: 1px solid #1f421f;
            transition: background 0.15s, border-color 0.15s, color 0.15s;
            white-space: nowrap;
            overflow: hidden;
        }
        .sidebar-nav-item:hover {
            background: #2d5a2d;
            color: #fff;
            border-left-color: #4caf50;
        }
        .sidebar-nav-item.active {
            background: #2e7d32;
            color: #fff;
            border-left-color: #69f0ae;
            font-weight: 700;
        }
        .sidebar-nav-item i {
            width: 17px;
            font-size: 13px;
            color: #4caf50;
            flex-shrink: 0;
        }
        .sidebar-nav-item.active i { color: #69f0ae; }
        .sidebar-nav-item .nav-active-dot {
            margin-left: auto;
            font-size: 8px;
            color: #69f0ae;
            flex-shrink: 0;
        }

        .sidebar-bottom {
            border-top: 2px solid #2d5a2d;
            flex-shrink: 0;
        }

        /* ========= MAIN AREA ========= */
        #admin-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        /* ========= TOPBAR ========= */
        #admin-topbar {
            background: #fff;
            border-bottom: 2px solid #4caf50;
            height: 50px;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            flex-shrink: 0;
            z-index: 100;
            overflow: hidden;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }
        .topbar-title {
            font-size: 13px;
            font-weight: 700;
            color: #1b5e20;
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
        }
        .topbar-breadcrumb {
            font-size: 10px;
            color: #888;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 300px;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .topbar-date {
            font-size: 11px;
            color: #aaa;
            white-space: nowrap;
        }
        .topbar-user-badge {
            background: #e8f5e9;
            border: 1px solid #4caf50;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #1b5e20;
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }
        .topbar-avatar {
            width: 26px;
            height: 26px;
            background: #2e7d32;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid #4caf50;
            flex-shrink: 0;
        }
        .hamburger-btn {
            background: none;
            border: 1px solid #4caf50;
            padding: 5px 9px;
            color: #1b5e20;
            cursor: pointer;
            font-size: 13px;
            display: none;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ========= CONTENT SCROLL AREA ========= */
        #admin-content {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 18px 20px;
        }
        #admin-content::-webkit-scrollbar { width: 6px; }
        #admin-content::-webkit-scrollbar-track { background: #eef4ee; }
        #admin-content::-webkit-scrollbar-thumb { background: #4caf50; }

        /* ========= EXCEL TABLE ========= */
        .excel-table-wrap {
            background: #fff;
            border: 2px solid #4caf50;
            overflow: hidden;
            margin-bottom: 18px;
            width: 100%;
        }
        .excel-table-scroll {
            overflow-x: auto;
            width: 100%;
        }
        .excel-table-scroll::-webkit-scrollbar { height: 5px; }
        .excel-table-scroll::-webkit-scrollbar-track { background: #f1f8f1; }
        .excel-table-scroll::-webkit-scrollbar-thumb { background: #4caf50; }
        .excel-table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        .excel-table thead tr { background: #1b5e20; color: #fff; }
        .excel-table thead th {
            padding: 9px 13px;
            text-align: left;
            font-weight: 700;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-right: 1px solid #2e7d32;
            white-space: nowrap;
        }
        .excel-table thead th:last-child { border-right: none; }
        .excel-table tbody tr {
            border-bottom: 1px solid #c8e6c9;
            transition: background 0.1s;
        }
        .excel-table tbody tr:nth-child(even) { background: #f1f8f1; }
        .excel-table tbody tr:hover { background: #dcedc8 !important; }
        .excel-table tbody td {
            padding: 8px 13px;
            font-size: 12.5px;
            color: #212121;
            border-right: 1px solid #e8f5e9;
            vertical-align: middle;
        }
        .excel-table tbody td:last-child { border-right: none; }
        .excel-table tfoot tr { background: #e8f5e9; border-top: 2px solid #4caf50; }
        .excel-table tfoot td { padding: 9px 13px; font-size: 12px; }

        /* ========= EXCEL CARD ========= */
        .excel-card {
            background: #fff;
            border: 2px solid #4caf50;
            margin-bottom: 18px;
            width: 100%;
            overflow: hidden;
        }
        .excel-card-header {
            background: #1b5e20;
            color: #fff;
            padding: 9px 15px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 2px solid #4caf50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }
        .excel-card-body { padding: 14px; }

        /* ========= STAT CARDS ========= */
        .stat-card {
            background: #fff;
            border: 2px solid #4caf50;
            border-top: 4px solid #2e7d32;
            padding: 14px 18px;
            min-width: 0;
        }
        .stat-card .stat-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #388e3c;
            margin-bottom: 5px;
        }
        .stat-card .stat-value {
            font-size: 26px;
            font-weight: 800;
            color: #1b5e20;
            line-height: 1;
        }
        .stat-card .stat-icon {
            width: 38px; height: 38px;
            background: #e8f5e9;
            border: 1px solid #4caf50;
            display: flex; align-items: center; justify-content: center;
            color: #2e7d32;
            font-size: 15px;
            flex-shrink: 0;
        }
        .stat-card .stat-change { font-size: 11px; font-weight: 600; margin-top: 3px; }
        .stat-change.up { color: #2e7d32; }
        .stat-change.down { color: #d32f2f; }

        /* ========= FORM INPUTS ========= */
        .excel-input {
            width: 100%;
            padding: 8px 11px;
            border: 1px solid #4caf50;
            font-size: 13px;
            color: #212121;
            background: #fff;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
            min-width: 0;
        }
        .excel-input:focus {
            border-color: #1b5e20;
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
        }
        .excel-label {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #1b5e20;
            margin-bottom: 4px;
        }

        /* ========= BUTTONS ========= */
        .btn-excel-primary {
            background: #2e7d32;
            color: #fff;
            padding: 8px 18px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border: 2px solid #1b5e20;
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .btn-excel-primary:hover { background: #1b5e20; color: #fff; }

        .btn-excel-secondary {
            background: #fff;
            color: #1b5e20;
            padding: 8px 18px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border: 2px solid #4caf50;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .btn-excel-secondary:hover { background: #e8f5e9; color: #1b5e20; }

        .btn-excel-danger {
            background: #fff;
            color: #c62828;
            padding: 5px 9px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid #ef9a9a;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            white-space: nowrap;
        }
        .btn-excel-danger:hover { background: #ffebee; border-color: #c62828; }

        .btn-excel-edit {
            background: #fff;
            color: #0277bd;
            padding: 5px 9px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid #90caf9;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            white-space: nowrap;
        }
        .btn-excel-edit:hover { background: #e3f2fd; border-color: #0277bd; }

        /* ========= BADGES ========= */
        .badge-active {
            background: #e8f5e9; color: #1b5e20; border: 1px solid #4caf50;
            padding: 2px 7px; font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.5px;
            display: inline-block;
        }
        .badge-expired {
            background: #fff3e0; color: #e65100; border: 1px solid #ffb74d;
            padding: 2px 7px; font-size: 10px; font-weight: 700;
            text-transform: uppercase; display: inline-block;
        }
        .badge-suspended {
            background: #ffebee; color: #c62828; border: 1px solid #ef9a9a;
            padding: 2px 7px; font-size: 10px; font-weight: 700;
            text-transform: uppercase; display: inline-block;
        }

        /* ========= PAGE HEADER BAR ========= */
        .page-header-bar {
            background: #fff;
            border: 2px solid #4caf50;
            border-bottom: 3px solid #2e7d32;
            padding: 10px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            gap: 10px;
            flex-wrap: wrap;
        }
        .page-header-title {
            font-size: 14px;
            font-weight: 800;
            color: #1b5e20;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .page-header-meta {
            font-size: 10px;
            color: #888;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }

        /* ========= ROW NUMBER ========= */
        .row-num {
            background: #e8f5e9 !important;
            color: #388e3c;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            border-right: 2px solid #4caf50 !important;
            width: 36px;
            min-width: 36px;
            padding: 8px 4px !important;
        }
        .excel-table thead .row-num-header {
            background: #0f3810;
            text-align: center;
            width: 36px;
            min-width: 36px;
        }

        /* ========= MOBILE OVERLAY ========= */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 150;
        }
        #sidebar-overlay.active { display: block; }

        /* ========= RESPONSIVE ========= */
        @media (max-width: 900px) {
            #admin-sidebar {
                position: fixed;
                top: 0; left: 0;
                height: 100vh;
                transform: translateX(-230px);
                z-index: 200;
            }
            #admin-sidebar.mobile-open {
                transform: translateX(0);
            }
            #admin-main { width: 100vw; }
            .hamburger-btn { display: inline-flex !important; }
            .topbar-date { display: none !important; }
        }

        @media (max-width: 600px) {
            #admin-content { padding: 12px 10px; }
            .page-header-bar { padding: 8px 12px; }
            .topbar-title { font-size: 11px; }
            .topbar-user-badge span:not(.topbar-avatar) { display: none; }
        }

        /* ========= FORM GRID (used in view files) ========= */
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }
        .form-grid-1 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0;
        }
        .form-cell {
            padding: 11px 13px;
            border: 1px solid #c8e6c9;
        }
        @media (max-width: 580px) {
            .form-grid-2 { grid-template-columns: 1fr !important; }
        }

        /* ========= DASHBOARD GRID ========= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }
        @media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px)  { .stats-grid { grid-template-columns: 1fr; } }

        .dash-grid {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 16px;
        }
        @media (max-width: 1000px) { .dash-grid { grid-template-columns: 1fr; } }

        /* ========= MISC ========= */
        a { color: inherit; }
        select.excel-input { cursor: pointer; }
        textarea.excel-input { resize: vertical; }
        input[disabled].excel-input, textarea[disabled].excel-input {
            background: #f5f5f5;
            color: #888;
            cursor: not-allowed;
        }
        /* ========= PAGINATION ========= */
        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px;
            background: #f9fdf9;
            border: 1px solid #c8e6c9;
            border-top: 2px solid #4caf50;
            margin-top: -2px;
        }
        .pagination-info {
            font-size: 11px;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .pagination-links {
            display: flex;
            align-items: center;
            gap: 0;
        }
        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 30px;
            padding: 0 8px;
            font-size: 11px;
            font-weight: 700;
            color: #1b5e20;
            background: #fff;
            border: 1px solid #4caf50;
            border-right: none;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.12s, color 0.12s;
            white-space: nowrap;
        }
        .page-btn:last-child { border-right: 1px solid #4caf50; }
        .page-btn:hover { background: #e8f5e9; }
        .page-btn.active {
            background: #1b5e20;
            color: #fff;
            cursor: default;
            pointer-events: none;
        }
        .page-btn.disabled {
            color: #bbb;
            cursor: not-allowed;
            pointer-events: none;
            background: #f9f9f9;
        }
    </style>
</head>
<body>

<!-- Sidebar overlay (mobile) -->
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

<div id="gms-shell">
    <!-- ===== SIDEBAR ===== -->
    <aside id="admin-sidebar">
        <!-- Logo -->
        <div class="sidebar-logo">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <div class="logo-text"><span class="logo-accent">POWER</span>GYM</div>
                <span style="font-size:8px;color:#4caf50;letter-spacing:1px;font-weight:700;">v2.0</span>
            </div>
            <div class="logo-sub">Admin Panel</div>
        </div>

        <!-- Nav -->
        <div class="sidebar-nav-scroll">
            <div class="sidebar-section-label">Navigation</div>
            <?php
            $currentUrl = isset($_GET['url']) ? $_GET['url'] : '';
            $navItems = [
                ['url' => 'admin/dashboard', 'icon' => 'fas fa-th-large',       'label' => 'Dashboard'],
                ['url' => 'admin/members',   'icon' => 'fas fa-users',           'label' => 'Members'],
                ['url' => 'admin/trainers',  'icon' => 'fas fa-user-tie',        'label' => 'Trainers'],
                ['url' => 'admin/plans',     'icon' => 'fas fa-list-alt',        'label' => 'Membership Plans'],
                ['url' => 'admin/attendance','icon' => 'fas fa-calendar-check',  'label' => 'Attendance'],
                ['url' => 'admin/schedules', 'icon' => 'fas fa-clock',           'label' => 'Schedules'],
                ['url' => 'admin/reports',   'icon' => 'fas fa-chart-bar',       'label' => 'Reports'],
            ];
            foreach($navItems as $item):
                $isActive = (strpos($currentUrl, $item['url']) !== false);
            ?>
            <a href="<?php echo URLROOT; ?>/<?php echo $item['url']; ?>"
               class="sidebar-nav-item<?php echo $isActive ? ' active' : ''; ?>">
                <i class="<?php echo $item['icon']; ?>"></i>
                <span><?php echo $item['label']; ?></span>
                <?php if($isActive): ?><span class="nav-active-dot">●</span><?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Bottom logout -->
        <div class="sidebar-bottom">
            <a href="<?php echo URLROOT; ?>/users/logout"
               class="sidebar-nav-item" style="color:#ef9a9a;">
                <i class="fas fa-sign-out-alt" style="color:#ef9a9a;"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- ===== MAIN ===== -->
    <div id="admin-main">

        <!-- Topbar -->
        <div id="admin-topbar">
            <div class="topbar-left">
                <button class="hamburger-btn" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div style="min-width:0;">
                    <div class="topbar-title">PowerGym GMS</div>
                    <div class="topbar-breadcrumb">
                        Admin &rsaquo; <?php echo isset($_GET['url']) ? ucwords(str_replace('/', ' &rsaquo; ', $_GET['url'])) : 'Dashboard'; ?>
                    </div>
                </div>
            </div>
            <div class="topbar-right">
                <div class="topbar-date"><?php echo date('D, d M Y'); ?></div>
                <div class="topbar-user-badge">
                    <span class="topbar-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></span>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </div>
            </div>
        </div>

        <!-- Scrollable content -->
        <div id="admin-content">
