<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Load Chart.js CDN for Analytics Dashboard Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
    // Calculate statistics for stat cards and charts
    $totalProjects = count($projects);
    $completedCount = 0;
    $inProgressCount = 0;
    $notStartedCount = 0;

    $totalLapanganFiles = 0;
    $totalPancangFiles = 0;
    $totalLeicaFiles = 0;

    foreach ($projects as $proj) {
        if ($proj['completeness_percentage'] >= 100) {
            $completedCount++;
        } elseif ($proj['completeness_percentage'] == 0 && $proj['total_surveys'] == 0) {
            $notStartedCount++;
        } else {
            $inProgressCount++;
        }

        $totalLapanganFiles += (int)$proj['lapangan_count'];
        $totalPancangFiles += (int)$proj['pancang_count'];
        $totalLeicaFiles += (int)$proj['leica_count'];
    }

    // Process global survey review status aggregates
    $approvedSurveys = 0;
    $pendingSurveys = 0;
    $rejectedSurveys = 0;
    foreach ($globalStatuses as $statusRow) {
        $statusName = strtolower($statusRow['status']);
        if ($statusName === 'approved') {
            $approvedSurveys += (int)$statusRow['count'];
        } elseif ($statusName === 'pending') {
            $pendingSurveys += (int)$statusRow['count'];
        } elseif ($statusName === 'rejected') {
            $rejectedSurveys += (int)$statusRow['count'];
        }
    }

    // Process surveyor contributions
    $surveyorNames = [];
    $surveyorCounts = [];
    foreach ($surveyorContributions as $row) {
        $surveyorNames[] = !empty($row['surveyor_name']) ? $row['surveyor_name'] : 'Anonim';
        $surveyorCounts[] = (int)$row['count'];
    }
?>

<style>
    /* Dynamic width override specifically for the dashboard overview context */
    .container {
        max-width: 1600px !important;
        width: 100%;
    }

    .overview-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(226, 232, 240, 0.6);
        border-radius: 28px;
        padding: 2.5rem;
        box-shadow: 0 30px 60px -15px rgba(15, 23, 42, 0.04);
        animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .overview-header {
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .overview-badge {
        background: rgba(139, 92, 246, 0.08);
        border: 1px solid rgba(139, 92, 246, 0.2);
        color: #8b5cf6;
        padding: 0.4rem 1rem;
        border-radius: 30px;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.5rem;
    }

    /* Executive Stat Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 22px;
        padding: 1.75rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.02);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 140px;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 35px -10px rgba(99, 102, 241, 0.08);
        border-color: rgba(99, 102, 241, 0.25);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
    }

    .stat-blue::before { background: linear-gradient(to bottom, #2563eb, #38bdf8); }
    .stat-green::before { background: linear-gradient(to bottom, #10b981, #34d399); }
    .stat-amber::before { background: linear-gradient(to bottom, #f59e0b, #fbbf24); }
    .stat-slate::before { background: linear-gradient(to bottom, #64748b, #cbd5e1); }

    .stat-title {
        font-size: 0.825rem;
        font-weight: 700;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-desc {
        font-size: 0.825rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .stat-icon {
        position: absolute;
        right: 1.5rem;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.08;
        color: var(--text-primary);
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: translateY(-50%) scale(1.15) rotate(3deg);
        opacity: 0.16;
    }

    /* Premium Navigation Tabs */
    .view-tabs-container {
        display: flex;
        gap: 0.5rem;
        border-bottom: 1.5px solid var(--border-color);
        margin-bottom: 2rem;
        padding-bottom: 0.25rem;
    }

    .view-tab {
        border: none;
        background: transparent;
        padding: 0.75rem 1.5rem;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--text-secondary);
        cursor: pointer;
        position: relative;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .view-tab:hover {
        color: var(--text-primary);
    }

    .view-tab.active {
        color: var(--accent-primary);
    }

    .view-tab.active::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 100%;
        height: 3.5px;
        background: var(--accent-gradient);
        border-radius: 4px;
    }

    /* Smart Toolbar */
    .toolbar {
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 20px;
        padding: 1.25rem 1.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1.25rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.01);
    }

    .search-wrapper {
        position: relative;
        flex: 1;
        max-width: 420px;
        min-width: 280px;
    }

    .search-input {
        width: 100%;
        height: 48px;
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 0 1rem 0 3rem;
        outline: none;
        font-family: inherit;
        font-size: 0.95rem;
        color: var(--text-primary);
        transition: var(--transition);
        font-weight: 500;
    }

    .search-input:focus {
        border-color: var(--accent-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.08);
    }

    .search-icon {
        position: absolute;
        left: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
    }

    .filter-tabs {
        display: flex;
        gap: 0.35rem;
        background: rgba(15, 23, 42, 0.04);
        padding: 0.3rem;
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.01);
    }

    .filter-tab {
        border: none;
        background: transparent;
        padding: 0.55rem 1.25rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-secondary);
        border-radius: 11px;
        cursor: pointer;
        transition: var(--transition);
    }

    .filter-tab:hover {
        color: var(--text-primary);
    }

    .filter-tab.active {
        background: #ffffff;
        color: var(--accent-primary);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .select-limit {
        height: 40px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        padding: 0 0.75rem;
        outline: none;
        font-family: inherit;
        background: #ffffff;
        font-weight: 600;
        color: var(--text-primary);
        cursor: pointer;
        transition: var(--transition);
    }

    .select-limit:focus {
        border-color: var(--accent-primary);
    }

    /* Enterprise Table Layout */
    .enterprise-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 0.85rem;
        margin-top: 0.5rem;
    }

    .enterprise-table th {
        background: transparent;
        color: var(--text-secondary);
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 1rem 1.5rem;
        border-bottom: 2px solid var(--border-color);
        text-align: left;
    }

    .table-row {
        background: #ffffff;
        border: 1px solid var(--border-color);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .table-row:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -8px rgba(99, 102, 241, 0.08);
        border-color: rgba(99, 102, 241, 0.22);
    }

    .table-row td {
        padding: 1.35rem 1.5rem;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
        color: var(--text-primary);
        font-size: 0.95rem;
        vertical-align: middle;
    }

    .table-row td:first-child {
        border-left: 1px solid var(--border-color);
        border-top-left-radius: 16px;
        border-bottom-left-radius: 16px;
        font-weight: 700;
    }

    .table-row td:last-child {
        border-right: 1px solid var(--border-color);
        border-top-right-radius: 16px;
        border-bottom-right-radius: 16px;
    }

    /* Progress Indicators */
    .progress-bar-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        width: 100%;
        max-width: 260px;
    }

    .progress-track {
        flex: 1;
        height: 8px;
        background: #f1f5f9;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        border: 1px solid rgba(0,0,0,0.02);
    }

    .progress-fill {
        height: 100%;
        border-radius: 20px;
        transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .bg-success-gradient {
        background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
    }

    .bg-warning-gradient {
        background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%);
    }

    .bg-danger-gradient {
        background: linear-gradient(90deg, #ef4444 0%, #f97316 100%);
    }

    .progress-badge {
        font-size: 0.8rem;
        font-weight: 800;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        min-width: 48px;
        text-align: center;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .progress-text-label {
        font-size: 0.825rem;
        font-weight: 700;
        color: var(--text-secondary);
        display: block;
        margin-bottom: 0.25rem;
    }

    /* Module Status Badges */
    .module-chips-wrapper {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .module-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.4rem 0.75rem;
        border-radius: 12px;
        font-size: 0.78rem;
        font-weight: 700;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid transparent;
        cursor: help;
        position: relative;
    }

    .chip-empty {
        background: rgba(148, 163, 184, 0.05);
        color: #64748b;
        border-color: rgba(148, 163, 184, 0.15);
    }

    .chip-pending {
        background: rgba(245, 158, 11, 0.06);
        color: #d97706;
        border-color: rgba(245, 158, 11, 0.18);
    }

    .chip-approved {
        background: rgba(16, 185, 129, 0.06);
        color: #059669;
        border-color: rgba(16, 185, 129, 0.18);
    }

    .module-chip:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.03);
    }

    /* Buttons */
    .btn-rekap-detail {
        background: rgba(99, 102, 241, 0.08) !important;
        color: var(--accent-primary) !important;
        border: 1px solid rgba(99, 102, 241, 0.15) !important;
    }
    .btn-rekap-detail:hover {
        background: var(--accent-primary) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }
    .btn-rekap-download {
        background: rgba(16, 185, 129, 0.08) !important;
        color: var(--success) !important;
        border: 1px solid rgba(16, 185, 129, 0.15) !important;
    }
    .btn-rekap-download:hover {
        background: var(--success) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1.5px solid var(--border-color);
        font-size: 0.875rem;
        color: var(--text-secondary);
        flex-wrap: wrap;
        gap: 1rem;
    }

    .paginator {
        display: flex;
        gap: 0.35rem;
    }

    .paginator-btn {
        height: 38px;
        min-width: 38px;
        padding: 0 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-weight: 600;
        color: var(--text-primary);
        cursor: pointer;
        transition: var(--transition);
        outline: none;
    }

    .paginator-btn:hover {
        border-color: rgba(99, 102, 241, 0.4);
        color: var(--accent-primary);
    }

    .paginator-btn.active {
        background: var(--accent-primary);
        color: #ffffff;
        border-color: var(--accent-primary);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .paginator-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        border-color: var(--border-color);
        color: var(--text-secondary);
    }

    /* Tooltips */
    .tooltip-wrapper {
        position: relative;
        display: inline-block;
    }
    .tooltip-content {
        visibility: hidden;
        width: 150px;
        background-color: #0f172a;
        color: #ffffff;
        text-align: center;
        border-radius: 8px;
        padding: 0.45rem 0.75rem;
        position: absolute;
        z-index: 100;
        bottom: 125%;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity 0.25s, transform 0.25s;
        font-size: 0.75rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.25);
        pointer-events: none;
    }
    .tooltip-content::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #0f172a transparent transparent transparent;
    }
    .tooltip-wrapper:hover .tooltip-content {
        visibility: visible;
        opacity: 0.95;
        transform: translate(-50%, -4px);
    }

    /* Donut & Bar Chart Layouts */
    .charts-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
        margin-bottom: 1.5rem;
    }

    .chart-card {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 22px;
        padding: 1.75rem;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.02);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        min-height: 360px;
        transition: var(--transition);
    }

    .chart-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px -10px rgba(0,0,0,0.04);
        border-color: rgba(99, 102, 241, 0.18);
    }

    .chart-card-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--text-primary);
        align-self: flex-start;
        margin-bottom: 1.5rem;
        border-left: 4px solid var(--accent-primary);
        padding-left: 0.65rem;
        line-height: 1.2;
    }

    .chart-wrapper-canvas {
        width: 100%;
        height: 260px;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .charts-dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        .search-wrapper {
            max-width: none;
        }
        .filter-tabs {
            overflow-x: auto;
            justify-content: flex-start;
        }
        .view-tab {
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
        }
    }
</style>

<div class="overview-card">
    <!-- Header -->
    <div class="overview-header">
        <div>
            <span class="overview-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                Evaluasi Proyek Skala Besar
            </span>
            <h1 class="page-title" style="background: linear-gradient(135deg, #0f172a 30%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 2.25rem;">
                Overview Rekapitulasi Proyek
            </h1>
            <p class="page-subtitle">Rangkuman kelengkapan berkas survei lapangan, data pancang, dan data leica untuk ribuan ID proyek aktif</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <!-- Total Projects -->
        <div class="stat-card stat-blue">
            <h3 class="stat-title">Total Project ID</h3>
            <div class="stat-value"><?= $totalProjects ?></div>
            <div class="stat-desc">Terdaftar dalam sistem</div>
            <div class="stat-icon">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                </svg>
            </div>
        </div>

        <!-- Completed Projects -->
        <div class="stat-card stat-green">
            <h3 class="stat-title">Lengkap (100%)</h3>
            <div class="stat-value"><?= $completedCount ?></div>
            <div class="stat-desc">3 dari 3 modul terverifikasi</div>
            <div class="stat-icon">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="9 11 12 14 17 9"></polyline>
                </svg>
            </div>
        </div>

        <!-- In Progress Projects -->
        <div class="stat-card stat-amber">
            <h3 class="stat-title">Sedang Berjalan</h3>
            <div class="stat-value"><?= $inProgressCount ?></div>
            <div class="stat-desc">Unggahan data parsial</div>
            <div class="stat-icon">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
        </div>

        <!-- Not Started Projects -->
        <div class="stat-card stat-slate">
            <h3 class="stat-title">Belum Dimulai</h3>
            <div class="stat-value"><?= $notStartedCount ?></div>
            <div class="stat-desc">Belum ada unggahan data</div>
            <div class="stat-icon">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                </svg>
            </div>
        </div>
    </div>

    <!-- Tab Toggler Container -->
    <div class="view-tabs-container">
        <button class="view-tab active" id="tab-btn-table" onclick="switchMainTab('table')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="9" y1="3" x2="9" y2="21"></line>
                <line x1="15" y1="3" x2="15" y2="21"></line>
            </svg>
            Tabel Rekapitulasi Proyek
        </button>
        <button class="view-tab" id="tab-btn-analytics" onclick="switchMainTab('analytics')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="18" y1="20" x2="18" y2="10"></line>
                <line x1="12" y1="20" x2="12" y2="4"></line>
                <line x1="6" y1="20" x2="6" y2="14"></line>
            </svg>
            Visualisasi & Grafik Analitik
        </button>
    </div>

    <!-- ================= SECTION 1: TABEL REKAPITULASI ================= -->
    <div id="section-view-table">
        <!-- Smart Control Toolbar -->
        <div class="toolbar">
            <!-- Live Fuzzy Search -->
            <div class="search-wrapper">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="search-icon">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="search-input" class="search-input" placeholder="Cari Project ID atau Nama Proyek...">
            </div>

            <!-- Progress Filtering Tabs -->
            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">Semua Proyek</button>
                <button class="filter-tab" data-filter="complete">Lengkap (100%)</button>
                <button class="filter-tab" data-filter="in_progress">Sedang Berjalan</button>
                <button class="filter-tab" data-filter="not_started">Belum Mulai</button>
            </div>

            <!-- Items Per Page -->
            <div class="pagination-controls">
                <span>Tampilkan</span>
                <select id="select-limit" class="select-limit">
                    <option value="10">10 Baris</option>
                    <option value="25" selected>25 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="100">100 Baris</option>
                </select>
            </div>
        </div>

        <?php if (empty($projects)) : ?>
            <div class="empty-state" style="padding: 4rem; text-align: center;">
                <div style="font-size: 3rem; color: #94a3b8; margin-bottom: 1rem;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    </svg>
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary);">Belum Ada Project ID</h3>
                <p style="color: var(--text-secondary); margin-top: 0.5rem;">Belum ada Project ID terdaftar dalam database. Silakan daftarkan melalui menu "Daftar Proyek".</p>
            </div>
        <?php else : ?>
            <table class="enterprise-table">
                <thead>
                    <tr>
                        <th style="width: 12%;">Project ID</th>
                        <th style="width: 25%;">Nama Proyek</th>
                        <th style="width: 25%;">Progress Kelengkapan</th>
                        <th style="width: 23%;">Kelengkapan Berkas (3 Modul)</th>
                        <th style="width: 15%; text-align: right;">Aksi Terpadu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $proj) : ?>
                        <?php
                            $lapStatus = $proj['lapangan_status'];
                            $panStatus = $proj['pancang_status'];
                            $leiStatus = $proj['leica_status'];
                            
                            $pct = $proj['completeness_percentage'];
                            $progressBarClass = 'bg-danger-gradient';
                            $badgeColor = '#ef4444';
                            $badgeBg = 'rgba(239, 68, 68, 0.08)';
                            if ($pct >= 100) {
                                $progressBarClass = 'bg-success-gradient';
                                $badgeColor = '#10b981';
                                $badgeBg = 'rgba(16, 185, 129, 0.08)';
                            } elseif ($pct > 0) {
                                $progressBarClass = 'bg-warning-gradient';
                                $badgeColor = '#f59e0b';
                                $badgeBg = 'rgba(245, 158, 11, 0.08)';
                            }
                        ?>
                        <tr class="table-row project-row" 
                            data-id="<?= esc($proj['id']) ?>" 
                            data-project-id="<?= esc(strtolower($proj['project_id'])) ?>" 
                            data-project-name="<?= esc(strtolower($proj['project_name'])) ?>"
                            data-completeness="<?= $pct ?>"
                            data-total-surveys="<?= $proj['total_surveys'] ?>">
                            
                            <!-- Project ID -->
                            <td style="color: var(--accent-primary); font-family: monospace; font-size: 1.05rem; font-weight: 700;">
                                <?= esc($proj['project_id']) ?>
                            </td>
                            
                            <!-- Project Name -->
                            <td style="font-weight: 600;">
                                <?= esc($proj['project_name']) ?>
                            </td>
                            
                            <!-- Progress Kelengkapan -->
                            <td>
                                <span class="progress-text-label">Penyelesaian Berkas</span>
                                <div class="progress-bar-wrapper">
                                    <div class="progress-track">
                                        <div class="progress-fill <?= $progressBarClass ?>" style="width: <?= $pct ?>%;"></div>
                                    </div>
                                    <span class="progress-badge" style="color: <?= $badgeColor ?>; background: <?= $badgeBg ?>; border-color: rgba(0,0,0,0.02);">
                                        <?= $pct ?>%
                                    </span>
                                </div>
                            </td>
                            
                            <!-- Module Status Badges (Completeness Cards) -->
                            <td>
                                <div class="module-chips-wrapper">
                                    <!-- Modul 1: Lapangan -->
                                    <div class="tooltip-wrapper">
                                        <?php if ($lapStatus === 'approved') : ?>
                                            <span class="module-chip chip-approved">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                                LAPANGAN
                                            </span>
                                            <span class="tooltip-content">Survei Lapangan: Lengkap & Disetujui</span>
                                        <?php elseif ($lapStatus === 'pending') : ?>
                                            <span class="module-chip chip-pending">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                                </svg>
                                                LAPANGAN
                                            </span>
                                            <span class="tooltip-content">Survei Lapangan: Menunggu Review QC</span>
                                        <?php else : ?>
                                            <span class="module-chip chip-empty">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                                </svg>
                                                LAPANGAN
                                            </span>
                                            <span class="tooltip-content">Survei Lapangan: Belum Ada Data</span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Modul 2: Pancang -->
                                    <div class="tooltip-wrapper">
                                        <?php if ($panStatus === 'approved') : ?>
                                            <span class="module-chip chip-approved">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                                PANCANG
                                            </span>
                                            <span class="tooltip-content">Data Pancang: Lengkap & Disetujui</span>
                                        <?php elseif ($panStatus === 'pending') : ?>
                                            <span class="module-chip chip-pending">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                                </svg>
                                                PANCANG
                                            </span>
                                            <span class="tooltip-content">Data Pancang: Menunggu Review QC</span>
                                        <?php else : ?>
                                            <span class="module-chip chip-empty">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                                </svg>
                                                PANCANG
                                            </span>
                                            <span class="tooltip-content">Data Pancang: Belum Ada Data</span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Modul 3: Leica -->
                                    <div class="tooltip-wrapper">
                                        <?php if ($leiStatus === 'approved') : ?>
                                            <span class="module-chip chip-approved">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                                LEICA
                                            </span>
                                            <span class="tooltip-content">Data Leica: Lengkap & Disetujui</span>
                                        <?php elseif ($leiStatus === 'pending') : ?>
                                            <span class="module-chip chip-pending">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                                </svg>
                                                LEICA
                                            </span>
                                            <span class="tooltip-content">Data Leica: Menunggu Review QC</span>
                                        <?php else : ?>
                                            <span class="module-chip chip-empty">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                                </svg>
                                                LEICA
                                            </span>
                                            <span class="tooltip-content">Data Leica: Belum Ada Data</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Aksi Terpadu -->
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 0.5rem; justify-content: flex-end; width: 100%;">
                                    <a href="<?= base_url('overview/' . $proj['id']) ?>" class="btn btn-secondary btn-sm btn-rekap-detail" title="Tinjau Rekap Berkas Proyek">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align: middle;">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12 5 19 12 12 19"></polyline>
                                        </svg>
                                        <span style="font-weight: 700; margin-left: 0.15rem;">Tinjau</span>
                                    </a>
                                    
                                    <?php if ($proj['total_surveys'] > 0) : ?>
                                        <a href="<?= base_url('overview/download-all/' . $proj['id']) ?>" class="btn btn-secondary btn-sm btn-rekap-download" title="Unduh Semua Berkas dalam ZIP">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align: middle;">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="7 10 12 15 17 10"></polyline>
                                                <line x1="12" y1="15" x2="12" y2="3"></line>
                                            </svg>
                                            <span style="font-weight: 700; margin-left: 0.15rem;">ZIP</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- High-Performance Pagination Footer -->
            <div class="table-footer">
                <div>
                    Menampilkan <strong id="info-start">0</strong> sampai <strong id="info-end">0</strong> dari <strong id="info-total">0</strong> proyek 
                    (<span style="color: var(--text-secondary);">Filter aktif dari total <strong id="info-total-global">0</strong> proyek</span>)
                </div>
                
                <div id="paginator" class="paginator">
                    <!-- Paginator buttons generated dynamically by Javascript -->
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ================= SECTION 2: VISUALISASI & ANALITIK ================= -->
    <div id="section-view-analytics" style="display: none;">
        <div class="charts-dashboard-grid">
            <!-- Chart 1: Rasio Kelengkapan Proyek (Donut) -->
            <div class="chart-card">
                <h4 class="chart-card-title">Rasio Kelengkapan Proyek</h4>
                <div class="chart-wrapper-canvas">
                    <canvas id="chartCompletenessRatio"></canvas>
                </div>
            </div>

            <!-- Chart 2: Kuantitas File per Modul (Bar) -->
            <div class="chart-card">
                <h4 class="chart-card-title">Kuantitas Unggahan File per Modul</h4>
                <div class="chart-wrapper-canvas">
                    <canvas id="chartModuleQuantity"></canvas>
                </div>
            </div>

            <!-- Chart 3: Distribusi Status Review QC (Pie) -->
            <div class="chart-card">
                <h4 class="chart-card-title">Distribusi Status Review QC (Global)</h4>
                <div class="chart-wrapper-canvas">
                    <canvas id="chartQCStatusDistribution"></canvas>
                </div>
            </div>

            <!-- Chart 4: Peringkat Keaktifan Surveyor (Horizontal Bar) -->
            <div class="chart-card">
                <h4 class="chart-card-title">Keaktifan Surveyor (Jumlah Upload)</h4>
                <div class="chart-wrapper-canvas">
                    <canvas id="chartSurveyorContributions"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- High-Performance Dashboard Controller Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // -------------------------------------------------------------
    // SECTION A: Tab Switching
    // -------------------------------------------------------------
    const tabBtnTable = document.getElementById('tab-btn-table');
    const tabBtnAnalytics = document.getElementById('tab-btn-analytics');
    const sectionTable = document.getElementById('section-view-table');
    const sectionAnalytics = document.getElementById('section-view-analytics');

    window.switchMainTab = function(tabName) {
        if (tabName === 'table') {
            tabBtnTable.classList.add('active');
            tabBtnAnalytics.classList.remove('active');
            sectionTable.style.display = 'block';
            sectionAnalytics.style.display = 'none';
        } else if (tabName === 'analytics') {
            tabBtnTable.classList.remove('active');
            tabBtnAnalytics.classList.add('active');
            sectionTable.style.display = 'none';
            sectionAnalytics.style.display = 'block';
            // Render chart animations perfectly upon tab activation
            renderCharts();
        }
    };

    // -------------------------------------------------------------
    // SECTION B: Table Filter, Search, Pagination
    // -------------------------------------------------------------
    const rows = Array.from(document.querySelectorAll('.project-row'));
    const searchInput = document.getElementById('search-input');
    const filterTabs = document.querySelectorAll('.filter-tab');
    const limitSelect = document.getElementById('select-limit');
    
    if (!searchInput || !limitSelect) return;

    let currentSearch = '';
    let currentFilter = 'all'; // all, complete, in_progress, not_started
    let currentPage = 1;
    let itemsPerPage = parseInt(limitSelect.value);

    function updateTable() {
        let filtered = rows;

        // 1. Live fuzzy search
        if (currentSearch) {
            filtered = filtered.filter(row => {
                const pid = row.getAttribute('data-project-id') || '';
                const pname = row.getAttribute('data-project-name') || '';
                return pid.includes(currentSearch) || pname.includes(currentSearch);
            });
        }

        // 2. Filter states tabs
        if (currentFilter === 'complete') {
            filtered = filtered.filter(row => parseInt(row.getAttribute('data-completeness')) >= 100);
        } else if (currentFilter === 'in_progress') {
            filtered = filtered.filter(row => {
                const pct = parseInt(row.getAttribute('data-completeness'));
                const tot = parseInt(row.getAttribute('data-total-surveys'));
                return pct < 100 && tot > 0;
            });
        } else if (currentFilter === 'not_started') {
            filtered = filtered.filter(row => parseInt(row.getAttribute('data-total-surveys')) === 0);
        }

        // 3. Setup Pagination index
        const totalItems = filtered.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;

        // Display rows inside bounds
        rows.forEach(row => row.style.display = 'none');
        filtered.slice(startIndex, endIndex).forEach(row => row.style.display = '');

        // Update footer information texts
        document.getElementById('info-start').textContent = totalItems === 0 ? 0 : startIndex + 1;
        document.getElementById('info-end').textContent = Math.min(endIndex, totalItems);
        document.getElementById('info-total').textContent = totalItems;
        document.getElementById('info-total-global').textContent = rows.length;

        renderPaginationControls(totalPages);
    }

    function renderPaginationControls(totalPages) {
        const paginator = document.getElementById('paginator');
        if (!paginator) return;
        paginator.innerHTML = '';

        // Previous arrow button
        const prevBtn = document.createElement('button');
        prevBtn.className = 'paginator-btn';
        prevBtn.innerHTML = `
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        `;
        prevBtn.disabled = currentPage === 1;
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                updateTable();
            }
        });
        paginator.appendChild(prevBtn);

        // Calculate pages to display (maximum 5 digits with sliding window)
        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, startPage + 4);
        if (endPage - startPage < 4) {
            startPage = Math.max(1, endPage - 4);
        }

        for (let i = startPage; i <= endPage; i++) {
            const btn = document.createElement('button');
            btn.className = 'paginator-btn' + (i === currentPage ? ' active' : '');
            btn.textContent = i;
            btn.addEventListener('click', () => {
                currentPage = i;
                updateTable();
            });
            paginator.appendChild(btn);
        }

        // Next arrow button
        const nextBtn = document.createElement('button');
        nextBtn.className = 'paginator-btn';
        nextBtn.innerHTML = `
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        `;
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                updateTable();
            }
        });
        paginator.appendChild(nextBtn);
    }

    // Input Search Listener
    searchInput.addEventListener('input', (e) => {
        currentSearch = e.target.value.toLowerCase().trim();
        currentPage = 1;
        updateTable();
    });

    // Navigation Tabs listener
    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentFilter = tab.getAttribute('data-filter');
            currentPage = 1;
            updateTable();
        });
    });

    // Page count changes limit listener
    limitSelect.addEventListener('change', (e) => {
        itemsPerPage = parseInt(e.target.value);
        currentPage = 1;
        updateTable();
    });

    // Run layout initializer
    updateTable();

    // -------------------------------------------------------------
    // SECTION C: Chart.js Initialization
    // -------------------------------------------------------------
    let chartsInitialized = false;
    let myCharts = [];

    function renderCharts() {
        if (chartsInitialized) return; // Prevent double rendering to avoid canvas issues
        chartsInitialized = true;

        // Chart 1: Rasio Kelengkapan Proyek (Donut Chart)
        const ctxCompleteness = document.getElementById('chartCompletenessRatio').getContext('2d');
        const completenessChart = new Chart(ctxCompleteness, {
            type: 'doughnut',
            data: {
                labels: ['Lengkap (100%)', 'Sedang Berjalan', 'Belum Mulai'],
                datasets: [{
                    data: [<?= $completedCount ?>, <?= $inProgressCount ?>, <?= $notStartedCount ?>],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.85)', // Green
                        'rgba(245, 158, 11, 0.85)',  // Amber
                        'rgba(148, 163, 184, 0.6)'    // Slate
                    ],
                    borderColor: [
                        '#10b981',
                        '#f59e0b',
                        '#94a3b8'
                    ],
                    borderWidth: 1.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { family: 'Outfit', weight: 600 }
                        }
                    }
                },
                cutout: '65%'
            }
        });
        myCharts.push(completenessChart);

        // Chart 2: Kuantitas File per Modul (Bar Chart)
        const ctxModule = document.getElementById('chartModuleQuantity').getContext('2d');
        const moduleChart = new Chart(ctxModule, {
            type: 'bar',
            data: {
                labels: ['Survei Lapangan', 'Data Pancang', 'Data Leica'],
                datasets: [{
                    label: 'Jumlah Unggahan File',
                    data: [<?= $totalLapanganFiles ?>, <?= $totalPancangFiles ?>, <?= $totalLeicaFiles ?>],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)', // Blue
                        'rgba(139, 92, 246, 0.8)', // Purple
                        'rgba(14, 165, 233, 0.8)'  // Cyan
                    ],
                    borderColor: [
                        '#3b82f6',
                        '#8b5cf6',
                        '#0ea5e9'
                    ],
                    borderWidth: 1.5,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: { family: 'Outfit', weight: 600 }
                        }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Outfit', weight: 600 }
                        }
                    }
                }
            }
        });
        myCharts.push(moduleChart);

        // Chart 3: Distribusi Status Review QC Global (Pie Chart)
        const ctxQC = document.getElementById('chartQCStatusDistribution').getContext('2d');
        const qcChart = new Chart(ctxQC, {
            type: 'pie',
            data: {
                labels: ['Disetujui (Approved)', 'Menunggu (Pending)', 'Ditolak (Rejected)'],
                datasets: [{
                    data: [<?= $approvedSurveys ?>, <?= $pendingSurveys ?>, <?= $rejectedSurveys ?>],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.85)', // Green
                        'rgba(245, 158, 11, 0.85)',  // Amber
                        'rgba(239, 68, 68, 0.85)'    // Red
                    ],
                    borderColor: [
                        '#10b981',
                        '#f59e0b',
                        '#ef4444'
                    ],
                    borderWidth: 1.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { family: 'Outfit', weight: 600 }
                        }
                    }
                }
            }
        });
        myCharts.push(qcChart);

        // Chart 4: Keaktifan Surveyor (Horizontal Bar Chart)
        const ctxSurveyor = document.getElementById('chartSurveyorContributions').getContext('2d');
        const surveyorChart = new Chart(ctxSurveyor, {
            type: 'bar',
            data: {
                labels: <?= json_encode($surveyorNames) ?>,
                datasets: [{
                    label: 'Jumlah Input Survei',
                    data: <?= json_encode($surveyorCounts) ?>,
                    backgroundColor: 'rgba(99, 102, 241, 0.75)', // Indigo
                    borderColor: '#6366f1',
                    borderWidth: 1.5,
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y', // Makes the bar chart horizontal
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: { family: 'Outfit', weight: 600 }
                        }
                    },
                    y: {
                        ticks: {
                            font: { family: 'Outfit', weight: 600 }
                        }
                    }
                }
            }
        });
        myCharts.push(surveyorChart);
    }
});
</script>

<?= $this->endSection() ?>
