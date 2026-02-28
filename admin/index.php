<?php
require_once __DIR__ . '/config.php';
require_login();
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard &mdash; A Very Handy Man to Know LLC</title>
<style>
/* ===================================================================
   CSS Variables & Reset
   =================================================================== */
:root {
    --sidebar-bg: #1a1a2e;
    --sidebar-hover: #16213e;
    --sidebar-active: #0f3460;
    --sidebar-text: #a0aec0;
    --sidebar-text-active: #ffffff;
    --sidebar-width: 260px;

    --accent: #2b5797;
    --accent-light: #3b6db5;
    --primary: #e87f35;
    --primary-dark: #d06a25;
    --primary-light: #f5a623;

    --bg: #f1f5f9;
    --card-bg: #ffffff;
    --text: #1e293b;
    --text-muted: #64748b;
    --border: #e2e8f0;

    --success: #10b981;
    --error: #ef4444;
    --warning: #f59e0b;
    --info: #3b82f6;

    --radius: 8px;
    --radius-lg: 12px;
    --shadow: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.06);
    --shadow-lg: 0 4px 16px rgba(0,0,0,0.1);

    --font: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    --mono: 'SF Mono', 'Fira Code', 'Fira Mono', 'Roboto Mono', monospace;

    --transition: 0.2s ease;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html { font-size: 16px; }

body {
    font-family: var(--font);
    background: var(--bg);
    color: var(--text);
    line-height: 1.6;
    min-height: 100vh;
    display: flex;
}

/* ===================================================================
   Sidebar
   =================================================================== */
.sidebar {
    width: var(--sidebar-width);
    min-height: 100vh;
    background: var(--sidebar-bg);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 100;
    display: flex;
    flex-direction: column;
    transition: transform var(--transition);
}

.sidebar-brand {
    padding: 1.5rem 1.25rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.sidebar-brand h2 {
    color: #fff;
    font-size: 0.9375rem;
    font-weight: 700;
    line-height: 1.3;
}

.sidebar-brand span {
    color: var(--primary);
    font-size: 0.75rem;
    font-weight: 500;
    display: block;
    margin-top: 0.25rem;
}

.sidebar-nav {
    flex: 1;
    padding: 0.75rem 0;
    overflow-y: auto;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.6875rem 1.25rem;
    color: var(--sidebar-text);
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all var(--transition);
    border-left: 3px solid transparent;
    cursor: pointer;
}

.sidebar-nav a:hover {
    background: var(--sidebar-hover);
    color: var(--sidebar-text-active);
}

.sidebar-nav a.active {
    background: var(--sidebar-active);
    color: var(--sidebar-text-active);
    border-left-color: var(--primary);
}

.sidebar-nav a svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    opacity: 0.7;
}

.sidebar-nav a.active svg,
.sidebar-nav a:hover svg {
    opacity: 1;
}

.sidebar-section-label {
    padding: 1.25rem 1.25rem 0.5rem;
    font-size: 0.6875rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: rgba(255,255,255,0.3);
}

.sidebar-footer {
    padding: 1rem 1.25rem;
    border-top: 1px solid rgba(255,255,255,0.08);
}

.sidebar-footer a {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--sidebar-text);
    text-decoration: none;
    font-size: 0.8125rem;
    transition: color var(--transition);
}

.sidebar-footer a:hover { color: var(--error); }

/* ===================================================================
   Main Content Area
   =================================================================== */
.main {
    margin-left: var(--sidebar-width);
    flex: 1;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Top bar */
.topbar {
    background: var(--card-bg);
    border-bottom: 1px solid var(--border);
    padding: 0 1.5rem;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 50;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.topbar-left h1 {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--text);
}

.hamburger {
    display: none;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.5rem;
    color: var(--text);
}

.hamburger svg { width: 24px; height: 24px; }

.topbar-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.save-indicator {
    font-size: 0.8125rem;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 0.375rem;
    opacity: 0;
    transition: opacity var(--transition);
}

.save-indicator.visible { opacity: 1; }

.save-indicator .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--success);
}

.save-indicator.saving .dot {
    background: var(--warning);
    animation: pulse 0.8s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

.btn-view-site {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.4375rem 0.875rem;
    background: var(--accent);
    color: #fff;
    text-decoration: none;
    border-radius: var(--radius);
    font-size: 0.8125rem;
    font-weight: 600;
    transition: background var(--transition);
}

.btn-view-site:hover { background: var(--accent-light); }

.btn-logout {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.4375rem 0.875rem;
    background: none;
    color: var(--text-muted);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    font-size: 0.8125rem;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    font-family: var(--font);
    transition: all var(--transition);
}

.btn-logout:hover { color: var(--error); border-color: var(--error); }

/* Content area */
.content {
    flex: 1;
    padding: 1.5rem;
    max-width: 1200px;
    width: 100%;
}

/* ===================================================================
   Cards & Stat Cards
   =================================================================== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: var(--card-bg);
    border-radius: var(--radius-lg);
    padding: 1.25rem 1.5rem;
    box-shadow: var(--shadow);
    border-left: 4px solid var(--accent);
    transition: box-shadow var(--transition);
}

.stat-card:hover { box-shadow: var(--shadow-lg); }

.stat-card:nth-child(1) { border-left-color: var(--accent); }
.stat-card:nth-child(2) { border-left-color: var(--primary); }
.stat-card:nth-child(3) { border-left-color: var(--success); }
.stat-card:nth-child(4) { border-left-color: var(--info); }

.stat-card .stat-label {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-muted);
    margin-bottom: 0.375rem;
}

.stat-card .stat-value {
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--text);
    line-height: 1.2;
}

.stat-card .stat-meta {
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-top: 0.25rem;
}

/* ===================================================================
   Section Card (content editor panels)
   =================================================================== */
.section-card {
    background: var(--card-bg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    margin-bottom: 1.5rem;
}

.section-card-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.section-card-header h2 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--text);
}

.section-card-body {
    padding: 1.5rem;
}

/* ===================================================================
   Form Elements
   =================================================================== */
.form-group {
    margin-bottom: 1.25rem;
}

.form-group label {
    display: block;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 0.375rem;
}

.form-group label .hint {
    font-weight: 400;
    color: var(--text-muted);
    font-size: 0.75rem;
}

.form-control {
    width: 100%;
    padding: 0.625rem 0.875rem;
    font-size: 0.875rem;
    font-family: var(--font);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    outline: none;
    transition: border-color var(--transition), box-shadow var(--transition);
    background: #fff;
    color: var(--text);
    line-height: 1.5;
}

.form-control:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(43, 87, 151, 0.12);
}

textarea.form-control {
    resize: vertical;
    min-height: 80px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    font-size: 0.875rem;
    font-weight: 600;
    font-family: var(--font);
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    transition: all var(--transition);
    text-decoration: none;
    line-height: 1.4;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: #fff;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(232, 127, 53, 0.35);
}

.btn-secondary {
    background: var(--accent);
    color: #fff;
}

.btn-secondary:hover {
    background: var(--accent-light);
}

.btn-outline {
    background: none;
    color: var(--text-muted);
    border: 1.5px solid var(--border);
}

.btn-outline:hover {
    border-color: var(--accent);
    color: var(--accent);
}

.btn-danger {
    background: none;
    color: var(--error);
    border: 1.5px solid var(--error);
    padding: 0.375rem 0.75rem;
    font-size: 0.8125rem;
}

.btn-danger:hover { background: var(--error); color: #fff; }

.btn-sm { padding: 0.375rem 0.75rem; font-size: 0.8125rem; }

.form-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px solid var(--border);
    margin-top: 1.5rem;
}

/* ===================================================================
   Service List (repeating items)
   =================================================================== */
.service-item {
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 1rem 1.25rem;
    margin-bottom: 0.75rem;
    position: relative;
    transition: border-color var(--transition);
}

.service-item:hover { border-color: var(--accent); }

.service-item-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.75rem;
}

.service-item-header .service-number {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--accent);
    background: rgba(43,87,151,0.08);
    padding: 0.125rem 0.5rem;
    border-radius: 4px;
}

/* ===================================================================
   Gallery / Image Grid
   =================================================================== */
.image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 1rem;
}

.image-slot {
    background: var(--card-bg);
    border: 2px dashed var(--border);
    border-radius: var(--radius-lg);
    padding: 1rem;
    text-align: center;
    transition: border-color var(--transition);
    position: relative;
    overflow: hidden;
}

.image-slot:hover { border-color: var(--accent); }

.image-slot .slot-label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text-muted);
    margin-bottom: 0.5rem;
}

.image-slot .preview {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    border-radius: var(--radius);
    background: var(--bg);
    display: block;
    margin-bottom: 0.5rem;
}

.image-slot .placeholder {
    width: 100%;
    aspect-ratio: 4/3;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--bg);
    border-radius: var(--radius);
    color: var(--text-muted);
    font-size: 0.8125rem;
    margin-bottom: 0.5rem;
}

.image-slot .placeholder svg {
    width: 32px;
    height: 32px;
    margin-bottom: 0.375rem;
    opacity: 0.4;
}

.image-slot input[type="file"] {
    display: none;
}

.image-slot .btn-upload {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    transition: background var(--transition);
    font-family: var(--font);
}

.image-slot .btn-upload:hover { background: var(--accent-light); }

/* ===================================================================
   Toast Notifications
   =================================================================== */
.toast-container {
    position: fixed;
    top: 1rem;
    right: 1rem;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.toast {
    min-width: 280px;
    padding: 0.875rem 1.25rem;
    border-radius: var(--radius);
    color: #fff;
    font-size: 0.875rem;
    font-weight: 500;
    box-shadow: var(--shadow-lg);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    animation: toastIn 0.3s ease-out;
    cursor: pointer;
}

.toast.success { background: var(--success); }
.toast.error   { background: var(--error); }
.toast.info    { background: var(--info); }

@keyframes toastIn {
    from { opacity: 0; transform: translateX(40px); }
    to   { opacity: 1; transform: translateX(0); }
}

@keyframes toastOut {
    from { opacity: 1; transform: translateX(0); }
    to   { opacity: 0; transform: translateX(40px); }
}

/* ===================================================================
   View Panels
   =================================================================== */
.view-panel { display: none; }
.view-panel.active { display: block; }

/* ===================================================================
   Dashboard Quick Info
   =================================================================== */
.quick-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-top: 1.5rem;
}

.quick-info-card {
    background: var(--card-bg);
    border-radius: var(--radius-lg);
    padding: 1.25rem 1.5rem;
    box-shadow: var(--shadow);
}

.quick-info-card h3 {
    font-size: 0.8125rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text-muted);
    margin-bottom: 0.75rem;
}

.quick-info-card p {
    font-size: 0.9375rem;
    color: var(--text);
    margin-bottom: 0.25rem;
}

/* ===================================================================
   Mobile Overlay
   =================================================================== */
.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 99;
}

.sidebar-overlay.active { display: block; }

/* ===================================================================
   Responsive
   =================================================================== */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .sidebar-overlay.active { display: block; }

    .main {
        margin-left: 0;
    }

    .hamburger {
        display: block;
    }

    .content {
        padding: 1rem;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .quick-info {
        grid-template-columns: 1fr;
    }

    .image-grid {
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    }

    .btn-view-site span { display: none; }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h2>A Very Handy Man<br>to Know LLC</h2>
        <span>Admin Panel</span>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Overview</div>
        <a href="#" class="nav-link active" data-view="dashboard">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            Dashboard
        </a>

        <div class="sidebar-section-label">Content</div>
        <a href="#" class="nav-link" data-view="hero">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
            Hero Section
        </a>
        <a href="#" class="nav-link" data-view="services">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
            Services
        </a>
        <a href="#" class="nav-link" data-view="about">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            About
        </a>
        <a href="#" class="nav-link" data-view="gallery">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            Gallery
        </a>

        <div class="sidebar-section-label">Settings</div>
        <a href="#" class="nav-link" data-view="business">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            Business Info
        </a>
        <a href="#" class="nav-link" data-view="seo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            SEO Settings
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
            Sign Out
        </a>
    </div>
</aside>

<!-- Main Content -->
<div class="main">
    <!-- Top Bar -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="hamburger" id="hamburgerBtn" aria-label="Toggle menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>
            <h1 id="pageTitle">Dashboard</h1>
        </div>
        <div class="topbar-right">
            <div class="save-indicator" id="saveIndicator">
                <span class="dot"></span>
                <span class="save-text">Saved</span>
            </div>
            <a href="../" class="btn-view-site" target="_blank">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                <span>View Site</span>
            </a>
            <a href="logout.php" class="btn-logout">Sign Out</a>
        </div>
    </header>

    <div class="content">
        <!-- ============================================================
             DASHBOARD VIEW
             ============================================================ -->
        <div class="view-panel active" id="view-dashboard">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Views</div>
                    <div class="stat-value" id="statTotal">--</div>
                    <div class="stat-meta">All time</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Today</div>
                    <div class="stat-value" id="statToday">--</div>
                    <div class="stat-meta" id="statTodayDate">--</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">This Month</div>
                    <div class="stat-value" id="statMonth">--</div>
                    <div class="stat-meta" id="statMonthLabel">--</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Avg Daily</div>
                    <div class="stat-value" id="statAvg">--</div>
                    <div class="stat-meta">Views per day</div>
                </div>
            </div>

            <div class="quick-info">
                <div class="quick-info-card">
                    <h3>Business Info</h3>
                    <p id="dashBizName">--</p>
                    <p id="dashBizPhone" style="color:var(--text-muted); font-size:0.875rem;">--</p>
                    <p id="dashBizAddress" style="color:var(--text-muted); font-size:0.875rem;">--</p>
                </div>
                <div class="quick-info-card">
                    <h3>Quick Actions</h3>
                    <div style="display:flex; flex-direction:column; gap:0.5rem; margin-top:0.25rem;">
                        <a href="#" class="btn btn-primary btn-sm" onclick="switchView('hero'); return false;">Edit Hero Section</a>
                        <a href="#" class="btn btn-secondary btn-sm" onclick="switchView('services'); return false;">Manage Services</a>
                        <a href="#" class="btn btn-outline btn-sm" onclick="switchView('gallery'); return false;">Upload Images</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================
             HERO SECTION VIEW
             ============================================================ -->
        <div class="view-panel" id="view-hero">
            <div class="section-card">
                <div class="section-card-header">
                    <h2>Hero Section</h2>
                </div>
                <div class="section-card-body">
                    <form id="heroForm" onsubmit="return saveSection('hero', this)">
                        <div class="form-group">
                            <label for="hero_headline">Headline</label>
                            <input type="text" id="hero_headline" name="headline" class="form-control" placeholder="Your main headline">
                        </div>
                        <div class="form-group">
                            <label for="hero_subheadline">Subheadline</label>
                            <textarea id="hero_subheadline" name="subheadline" class="form-control" rows="3" placeholder="Supporting text below headline"></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="hero_cta_primary">Primary CTA Button</label>
                                <input type="text" id="hero_cta_primary" name="cta_primary" class="form-control" placeholder="Get Free Estimate">
                            </div>
                            <div class="form-group">
                                <label for="hero_cta_secondary">Secondary CTA Button</label>
                                <input type="text" id="hero_cta_secondary" name="cta_secondary" class="form-control" placeholder="Call Now: (480) 528-4453">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="hero_badge">Badge Text <span class="hint">(small label above headline)</span></label>
                            <input type="text" id="hero_badge" name="badge" class="form-control" placeholder="5-Star Rated on Nextdoor">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Hero Section</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================================
             SERVICES VIEW
             ============================================================ -->
        <div class="view-panel" id="view-services">
            <div class="section-card">
                <div class="section-card-header">
                    <h2>Services</h2>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="addService()">+ Add Service</button>
                </div>
                <div class="section-card-body">
                    <form id="servicesForm" onsubmit="return saveServices(this)">
                        <div class="form-group">
                            <label for="services_heading">Section Heading</label>
                            <input type="text" id="services_heading" name="heading" class="form-control" placeholder="Complete Home Solutions">
                        </div>
                        <div class="form-group">
                            <label for="services_subheading">Section Subheading</label>
                            <textarea id="services_subheading" name="subheading" class="form-control" rows="2"></textarea>
                        </div>
                        <div id="servicesList"></div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Services</button>
                            <button type="button" class="btn btn-outline btn-sm" onclick="addService()">+ Add Another Service</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================================
             ABOUT VIEW
             ============================================================ -->
        <div class="view-panel" id="view-about">
            <div class="section-card">
                <div class="section-card-header">
                    <h2>About Section</h2>
                </div>
                <div class="section-card-body">
                    <form id="aboutForm" onsubmit="return saveSection('about', this)">
                        <div class="form-group">
                            <label for="about_heading">Heading</label>
                            <input type="text" id="about_heading" name="heading" class="form-control" placeholder="Meet Frank Warneka...">
                        </div>
                        <div class="form-group">
                            <label for="about_p1">Paragraph 1</label>
                            <textarea id="about_p1" name="paragraph_1" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="about_p2">Paragraph 2</label>
                            <textarea id="about_p2" name="paragraph_2" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="about_p3">Paragraph 3</label>
                            <textarea id="about_p3" name="paragraph_3" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="about_p4">Paragraph 4</label>
                            <textarea id="about_p4" name="paragraph_4" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save About Section</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================================
             GALLERY VIEW
             ============================================================ -->
        <div class="view-panel" id="view-gallery">
            <div class="section-card">
                <div class="section-card-header">
                    <h2>Image Gallery</h2>
                </div>
                <div class="section-card-body">
                    <p style="color:var(--text-muted); font-size:0.875rem; margin-bottom:1.25rem;">
                        Upload images for your website. Accepted formats: JPG, PNG, GIF, WebP. Max size: 5 MB.
                    </p>
                    <div class="image-grid" id="imageGrid">
                        <!-- Populated by JavaScript -->
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================
             BUSINESS INFO VIEW
             ============================================================ -->
        <div class="view-panel" id="view-business">
            <div class="section-card">
                <div class="section-card-header">
                    <h2>Business Information</h2>
                </div>
                <div class="section-card-body">
                    <form id="businessForm" onsubmit="return saveBusiness(this)">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="biz_name">Business Name</label>
                                <input type="text" id="biz_name" name="name" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="biz_dba">DBA / Trade Name</label>
                                <input type="text" id="biz_dba" name="dba" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="biz_owner">Owner Name</label>
                                <input type="text" id="biz_owner" name="owner" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="biz_phone">Phone Number</label>
                                <input type="text" id="biz_phone" name="phone" class="form-control" placeholder="(480) 528-4453">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="biz_street">Street Address</label>
                            <input type="text" id="biz_street" name="street" class="form-control">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="biz_city">City</label>
                                <input type="text" id="biz_city" name="city" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="biz_state">State</label>
                                <input type="text" id="biz_state" name="state" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="biz_zip">ZIP Code</label>
                                <input type="text" id="biz_zip" name="zip" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="biz_hours">Hours Display</label>
                                <input type="text" id="biz_hours" name="hours_display" class="form-control" placeholder="Available 24/7">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="biz_payments">Accepted Payments <span class="hint">(comma-separated)</span></label>
                            <input type="text" id="biz_payments" name="payments" class="form-control" placeholder="Cards, Cash, Check">
                        </div>
                        <div class="form-group">
                            <label for="biz_years">Years in Business</label>
                            <input type="number" id="biz_years" name="years_in_business" class="form-control" min="0">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Business Info</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================================
             SEO VIEW
             ============================================================ -->
        <div class="view-panel" id="view-seo">
            <div class="section-card">
                <div class="section-card-header">
                    <h2>SEO Settings</h2>
                </div>
                <div class="section-card-body">
                    <form id="seoForm" onsubmit="return saveSection('meta', this)">
                        <div class="form-group">
                            <label for="seo_title">Meta Title <span class="hint">(50-60 characters recommended)</span></label>
                            <input type="text" id="seo_title" name="title" class="form-control" placeholder="24/7 Handyman & General Contractor - Tempe AZ">
                            <div style="text-align:right; font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">
                                <span id="seoTitleCount">0</span> characters
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="seo_description">Meta Description <span class="hint">(150-160 characters recommended)</span></label>
                            <textarea id="seo_description" name="description" class="form-control" rows="3" placeholder="Tempe's trusted 24/7 handyman..."></textarea>
                            <div style="text-align:right; font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">
                                <span id="seoDescCount">0</span> characters
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="seo_keywords">Keywords <span class="hint">(comma-separated)</span></label>
                            <textarea id="seo_keywords" name="keywords" class="form-control" rows="3" placeholder="handyman Tempe AZ, general contractor..."></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save SEO Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div><!-- /.content -->
</div><!-- /.main -->

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- ================================================================
     JAVASCRIPT
     ================================================================ -->
<script>
(function() {
    'use strict';

    // -----------------------------------------------------------
    // Config
    // -----------------------------------------------------------
    const CSRF_TOKEN = <?= json_encode($csrfToken) ?>;
    let contentData = {};
    let statsData = {};

    // -----------------------------------------------------------
    // DOM Refs
    // -----------------------------------------------------------
    const sidebar      = document.getElementById('sidebar');
    const overlay      = document.getElementById('sidebarOverlay');
    const hamburger    = document.getElementById('hamburgerBtn');
    const pageTitle    = document.getElementById('pageTitle');
    const saveIndicator = document.getElementById('saveIndicator');
    const saveText     = saveIndicator.querySelector('.save-text');

    // -----------------------------------------------------------
    // Sidebar & Navigation
    // -----------------------------------------------------------
    const navLinks = document.querySelectorAll('.nav-link');
    const viewPanels = document.querySelectorAll('.view-panel');

    const viewTitles = {
        dashboard: 'Dashboard',
        hero:      'Hero Section',
        services:  'Services',
        about:     'About Section',
        gallery:   'Image Gallery',
        business:  'Business Info',
        seo:       'SEO Settings'
    };

    function switchView(viewId) {
        // Update nav
        navLinks.forEach(link => {
            link.classList.toggle('active', link.dataset.view === viewId);
        });
        // Update panels
        viewPanels.forEach(panel => {
            panel.classList.toggle('active', panel.id === 'view-' + viewId);
        });
        // Update title
        pageTitle.textContent = viewTitles[viewId] || 'Dashboard';
        // Close mobile sidebar
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    }

    // Expose globally for inline onclick handlers
    window.switchView = switchView;

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            switchView(this.dataset.view);
        });
    });

    // Mobile hamburger
    hamburger.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    });
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    });

    // -----------------------------------------------------------
    // Toast Notifications
    // -----------------------------------------------------------
    function showToast(message, type) {
        type = type || 'success';
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = 'toast ' + type;

        let icon = '';
        if (type === 'success') icon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';
        else if (type === 'error') icon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
        else icon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>';

        toast.innerHTML = icon + ' ' + message;
        container.appendChild(toast);

        toast.addEventListener('click', function() { removeToast(toast); });

        setTimeout(function() { removeToast(toast); }, 4000);
    }

    function removeToast(toast) {
        toast.style.animation = 'toastOut 0.3s ease-in forwards';
        setTimeout(function() { toast.remove(); }, 300);
    }

    // -----------------------------------------------------------
    // Save Indicator
    // -----------------------------------------------------------
    function showSaving() {
        saveIndicator.classList.add('visible', 'saving');
        saveText.textContent = 'Saving...';
    }

    function showSaved() {
        saveIndicator.classList.remove('saving');
        saveIndicator.classList.add('visible');
        saveText.textContent = 'Saved';
        setTimeout(function() {
            saveIndicator.classList.remove('visible');
        }, 3000);
    }

    // -----------------------------------------------------------
    // Load Data
    // -----------------------------------------------------------
    async function loadContent() {
        try {
            const resp = await fetch('../data/content.json?t=' + Date.now());
            if (!resp.ok) throw new Error('Failed to load content');
            contentData = await resp.json();
            populateAllForms();
        } catch (err) {
            console.error('Error loading content:', err);
            showToast('Could not load site content. Check that data/content.json exists.', 'error');
        }
    }

    async function loadStats() {
        try {
            const resp = await fetch('../data/stats.json?t=' + Date.now());
            if (!resp.ok) throw new Error('No stats');
            statsData = await resp.json();
        } catch (err) {
            statsData = { total: 0, today: 0, month: 0, avg_daily: 0 };
        }
        populateStats();
    }

    // -----------------------------------------------------------
    // Populate Stats
    // -----------------------------------------------------------
    function populateStats() {
        document.getElementById('statTotal').textContent = formatNumber(statsData.total || 0);
        document.getElementById('statToday').textContent = formatNumber(statsData.today || 0);
        document.getElementById('statMonth').textContent = formatNumber(statsData.month || 0);
        document.getElementById('statAvg').textContent = formatNumber(statsData.avg_daily || 0);

        const now = new Date();
        document.getElementById('statTodayDate').textContent = now.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' });
        document.getElementById('statMonthLabel').textContent = now.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    }

    function formatNumber(n) {
        if (typeof n !== 'number') n = parseInt(n) || 0;
        return n.toLocaleString();
    }

    // -----------------------------------------------------------
    // Populate All Forms
    // -----------------------------------------------------------
    function populateAllForms() {
        // Hero
        if (contentData.hero) {
            setVal('hero_headline', contentData.hero.headline);
            setVal('hero_subheadline', contentData.hero.subheadline);
            setVal('hero_cta_primary', contentData.hero.cta_primary);
            setVal('hero_cta_secondary', contentData.hero.cta_secondary);
            setVal('hero_badge', contentData.hero.badge);
        }

        // About
        if (contentData.about) {
            setVal('about_heading', contentData.about.heading);
            if (contentData.about.paragraphs) {
                setVal('about_p1', contentData.about.paragraphs[0] || '');
                setVal('about_p2', contentData.about.paragraphs[1] || '');
                setVal('about_p3', contentData.about.paragraphs[2] || '');
                setVal('about_p4', contentData.about.paragraphs[3] || '');
            }
        }

        // Services
        if (contentData.services) {
            setVal('services_heading', contentData.services.heading);
            setVal('services_subheading', contentData.services.subheading);
            renderServicesList(contentData.services.items || []);
        }

        // Business
        if (contentData.business) {
            setVal('biz_name', contentData.business.name);
            setVal('biz_dba', contentData.business.dba);
            setVal('biz_owner', contentData.business.owner);
            setVal('biz_phone', contentData.business.phone);
            setVal('biz_hours', contentData.business.hours_display);
            setVal('biz_years', contentData.business.years_in_business);
            if (contentData.business.payments) {
                setVal('biz_payments', contentData.business.payments.join(', '));
            }
            if (contentData.business.address) {
                setVal('biz_street', contentData.business.address.street);
                setVal('biz_city', contentData.business.address.city);
                setVal('biz_state', contentData.business.address.state);
                setVal('biz_zip', contentData.business.address.zip);
            }

            // Dashboard quick info
            document.getElementById('dashBizName').textContent = contentData.business.name || '--';
            document.getElementById('dashBizPhone').textContent = contentData.business.phone || '--';
            if (contentData.business.address) {
                document.getElementById('dashBizAddress').textContent = contentData.business.address.full || '--';
            }
        }

        // SEO
        if (contentData.meta) {
            setVal('seo_title', contentData.meta.title);
            setVal('seo_description', contentData.meta.description);
            setVal('seo_keywords', contentData.meta.keywords);
            updateCharCount('seo_title', 'seoTitleCount');
            updateCharCount('seo_description', 'seoDescCount');
        }

        // Gallery
        renderGallery();
    }

    function setVal(id, val) {
        const el = document.getElementById(id);
        if (el && val !== undefined && val !== null) el.value = val;
    }

    // -----------------------------------------------------------
    // SEO Character Counters
    // -----------------------------------------------------------
    function updateCharCount(inputId, countId) {
        const el = document.getElementById(inputId);
        const counter = document.getElementById(countId);
        if (el && counter) {
            counter.textContent = (el.value || '').length;
        }
    }

    document.getElementById('seo_title').addEventListener('input', function() { updateCharCount('seo_title', 'seoTitleCount'); });
    document.getElementById('seo_description').addEventListener('input', function() { updateCharCount('seo_description', 'seoDescCount'); });

    // -----------------------------------------------------------
    // Services List
    // -----------------------------------------------------------
    function renderServicesList(items) {
        const container = document.getElementById('servicesList');
        container.innerHTML = '';
        items.forEach(function(item, idx) {
            container.appendChild(createServiceItem(item, idx));
        });
    }

    function createServiceItem(item, idx) {
        const div = document.createElement('div');
        div.className = 'service-item';
        div.dataset.index = idx;
        div.innerHTML =
            '<div class="service-item-header">' +
                '<span class="service-number">Service #' + (idx + 1) + '</span>' +
                '<button type="button" class="btn btn-danger btn-sm" onclick="removeService(' + idx + ')">Remove</button>' +
            '</div>' +
            '<div class="form-row">' +
                '<div class="form-group">' +
                    '<label>Service Name</label>' +
                    '<input type="text" class="form-control svc-name" value="' + escapeAttr(item.name || '') + '">' +
                '</div>' +
                '<div class="form-group">' +
                    '<label>Icon ID</label>' +
                    '<input type="text" class="form-control svc-icon" value="' + escapeAttr(item.icon || '') + '">' +
                '</div>' +
            '</div>' +
            '<div class="form-group">' +
                '<label>Description</label>' +
                '<textarea class="form-control svc-desc" rows="2">' + escapeHtml(item.description || '') + '</textarea>' +
            '</div>';
        return div;
    }

    window.addService = function() {
        const container = document.getElementById('servicesList');
        const idx = container.children.length;
        container.appendChild(createServiceItem({ name: '', icon: '', description: '' }, idx));
        // Scroll into view
        container.lastChild.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    window.removeService = function(idx) {
        const container = document.getElementById('servicesList');
        const items = container.children;
        if (items[idx]) {
            items[idx].remove();
            // Re-number
            Array.from(container.children).forEach(function(el, i) {
                el.dataset.index = i;
                el.querySelector('.service-number').textContent = 'Service #' + (i + 1);
            });
        }
    };

    function collectServices() {
        const items = [];
        document.querySelectorAll('#servicesList .service-item').forEach(function(el) {
            const name = el.querySelector('.svc-name').value.trim();
            const icon = el.querySelector('.svc-icon').value.trim();
            const desc = el.querySelector('.svc-desc').value.trim();
            if (name) {
                items.push({
                    id: name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''),
                    icon: icon || 'tools',
                    name: name,
                    description: desc
                });
            }
        });
        return items;
    }

    // -----------------------------------------------------------
    // Gallery / Image Upload
    // -----------------------------------------------------------
    const imageSlots = [
        { key: 'logo', label: 'Logo', file: 'logo.png' },
        { key: 'hero', label: 'Hero Background', file: 'hero-bg.jpg' },
        { key: 'owner', label: 'Owner Photo', file: 'owner.jpg' },
        { key: 'drywall-before', label: 'Drywall - Before', file: 'drywall-before.jpg' },
        { key: 'drywall-after', label: 'Drywall - After', file: 'drywall-after.jpg' },
        { key: 'bathroom-before', label: 'Bathroom - Before', file: 'bathroom-before.jpg' },
        { key: 'bathroom-after', label: 'Bathroom - After', file: 'bathroom-after.jpg' },
        { key: 'painting-before', label: 'Painting - Before', file: 'painting-before.jpg' },
        { key: 'painting-after', label: 'Painting - After', file: 'painting-after.jpg' }
    ];

    function renderGallery() {
        const grid = document.getElementById('imageGrid');
        grid.innerHTML = '';
        imageSlots.forEach(function(slot) {
            const div = document.createElement('div');
            div.className = 'image-slot';
            div.id = 'slot-' + slot.key;

            const imgSrc = '../images/' + slot.file + '?t=' + Date.now();
            div.innerHTML =
                '<div class="slot-label">' + slot.label + '</div>' +
                '<img class="preview" src="' + imgSrc + '" alt="' + slot.label + '" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">' +
                '<div class="placeholder" style="display:none;">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>' +
                    'No image' +
                '</div>' +
                '<input type="file" accept=".jpg,.jpeg,.png,.gif,.webp" data-filename="' + slot.file + '" onchange="uploadImage(this)">' +
                '<button type="button" class="btn-upload" onclick="this.previousElementSibling.click()">Upload Image</button>';

            grid.appendChild(div);
        });
    }

    window.uploadImage = async function(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const filename = input.dataset.filename;

        // Validate size
        if (file.size > 5 * 1024 * 1024) {
            showToast('File too large. Maximum size is 5 MB.', 'error');
            input.value = '';
            return;
        }

        // Validate type
        const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowed.includes(file.type)) {
            showToast('Invalid file type. Use JPG, PNG, GIF, or WebP.', 'error');
            input.value = '';
            return;
        }

        const formData = new FormData();
        formData.append('image', file);
        formData.append('filename', filename);
        formData.append('csrf_token', CSRF_TOKEN);

        showSaving();

        try {
            const resp = await fetch('upload.php', {
                method: 'POST',
                body: formData
            });
            const data = await resp.json();
            if (data.success) {
                showToast('Image uploaded successfully!', 'success');
                // Refresh preview
                const slotKey = filename.replace(/\.[^.]+$/, '');
                const slotDiv = document.getElementById('slot-' + slotKey) || input.closest('.image-slot');
                if (slotDiv) {
                    const preview = slotDiv.querySelector('.preview');
                    const placeholder = slotDiv.querySelector('.placeholder');
                    if (preview) {
                        preview.src = '../images/' + filename + '?t=' + Date.now();
                        preview.style.display = 'block';
                    }
                    if (placeholder) placeholder.style.display = 'none';
                }
            } else {
                showToast(data.error || 'Upload failed.', 'error');
            }
        } catch (err) {
            showToast('Upload failed: ' + err.message, 'error');
        }

        showSaved();
        input.value = '';
    };

    // -----------------------------------------------------------
    // Save Handlers
    // -----------------------------------------------------------

    /**
     * Generic section save (hero, about, meta).
     */
    window.saveSection = function(section, form) {
        if (form && form.preventDefault) form.preventDefault();

        const payload = {};

        if (section === 'hero') {
            payload.headline      = getVal('hero_headline');
            payload.subheadline   = getVal('hero_subheadline');
            payload.cta_primary   = getVal('hero_cta_primary');
            payload.cta_secondary = getVal('hero_cta_secondary');
            payload.badge         = getVal('hero_badge');
        } else if (section === 'about') {
            payload.heading = getVal('about_heading');
            payload.paragraphs = [
                getVal('about_p1'),
                getVal('about_p2'),
                getVal('about_p3'),
                getVal('about_p4')
            ];
        } else if (section === 'meta') {
            payload.title       = getVal('seo_title');
            payload.description = getVal('seo_description');
            payload.keywords    = getVal('seo_keywords');
        }

        doSave(section, payload);
        return false;
    };

    /**
     * Services save.
     */
    window.saveServices = function(form) {
        if (form && form.preventDefault) form.preventDefault();

        const payload = {
            heading:    getVal('services_heading'),
            subheading: getVal('services_subheading'),
            items:      collectServices()
        };

        doSave('services', payload);
        return false;
    };

    /**
     * Business info save.
     */
    window.saveBusiness = function(form) {
        if (form && form.preventDefault) form.preventDefault();

        const phone = getVal('biz_phone');
        const payload = {
            name:              getVal('biz_name'),
            dba:               getVal('biz_dba'),
            owner:             getVal('biz_owner'),
            phone:             phone,
            phone_raw:         phone.replace(/\D/g, ''),
            address: {
                street: getVal('biz_street'),
                city:   getVal('biz_city'),
                state:  getVal('biz_state'),
                zip:    getVal('biz_zip'),
                full:   getVal('biz_street') + ', ' + getVal('biz_city') + ', ' + getVal('biz_state') + ' ' + getVal('biz_zip')
            },
            hours_display:     getVal('biz_hours'),
            years_in_business: parseInt(getVal('biz_years')) || 0,
            payments:          getVal('biz_payments').split(',').map(function(s) { return s.trim(); }).filter(Boolean),
            social_media:      (contentData.business && contentData.business.social_media) || {}
        };

        doSave('business', payload);
        return false;
    };

    /**
     * Core AJAX save.
     */
    async function doSave(section, data) {
        showSaving();

        try {
            const resp = await fetch('save.php', {
                method: 'POST',
                headers: {
                    'Content-Type':  'application/json',
                    'X-CSRF-Token':  CSRF_TOKEN
                },
                body: JSON.stringify({ section: section, data: data })
            });

            const result = await resp.json();
            if (result.success) {
                showToast('Saved successfully!', 'success');
                // Update local cache
                contentData[section] = data;
                // Update dashboard cards if business info changed
                if (section === 'business') {
                    document.getElementById('dashBizName').textContent = data.name || '--';
                    document.getElementById('dashBizPhone').textContent = data.phone || '--';
                    document.getElementById('dashBizAddress').textContent = data.address ? data.address.full : '--';
                }
            } else {
                showToast(result.error || 'Save failed.', 'error');
            }
        } catch (err) {
            showToast('Save failed: ' + err.message, 'error');
        }

        showSaved();
    }

    function getVal(id) {
        const el = document.getElementById(id);
        return el ? el.value : '';
    }

    // -----------------------------------------------------------
    // Utilities
    // -----------------------------------------------------------
    function escapeHtml(str) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    function escapeAttr(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    // -----------------------------------------------------------
    // Initialize
    // -----------------------------------------------------------
    loadContent();
    loadStats();

})();
</script>
</body>
</html>
