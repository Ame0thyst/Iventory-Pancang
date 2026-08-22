<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$passwordResetRequests = isset($passwordResetRequests) && is_array($passwordResetRequests) ? $passwordResetRequests : [];
$management_section = isset($management_section) ? (string)$management_section : 'reset';
$activityLogTotal = isset($activityLogTotal) ? (int)$activityLogTotal : 0;
$activityLogs = isset($activityLogs) && is_array($activityLogs) ? $activityLogs : [];
$projectProgress = isset($projectProgress) && is_array($projectProgress) ? $projectProgress : [];
$subordinates = isset($subordinates) && is_array($subordinates) ? $subordinates : [];
$avgSlaHours = isset($avgSlaHours) ? (float)$avgSlaHours : 0.0;
$cSurveyor = isset($cSurveyor)
    ? (is_array($cSurveyor) ? (string)($cSurveyor['fullname'] ?? '') : (string)$cSurveyor)
    : '';
?>

<!-- Load FontAwesome icons for creative flair -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Custom Styles for Futuristic Glassmorphism & Compact Cockpit UI -->
<style>
    /* Tab System Navigation */
    .tab-navigation-wrapper {
        display: flex;
        justify-content: center;
        margin-bottom: 2.25rem;
        animation: fadeInDown 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .tab-navigation {
        display: flex;
        gap: 0.5rem;
        background: rgba(15, 23, 42, 0.04);
        border: 1px solid rgba(15, 23, 42, 0.08);
        padding: 0.45rem;
        border-radius: 20px;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.8),
            0 4px 20px -5px rgba(0, 0, 0, 0.02);
    }

    .tab-btn {
        background: none;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 15px;
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--text-secondary);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        transition: all 0.35s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .tab-btn:hover {
        color: var(--text-primary);
        background: rgba(255, 255, 255, 0.6);
    }

    .tab-btn.active {
        color: #ffffff;
        background: linear-gradient(135deg, #0d9488 0%, #10b981 100%);
        box-shadow: 0 10px 20px -6px rgba(13, 148, 136, 0.35);
    }

    .tab-content {
        display: none;
        animation: tabFadeIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .tab-content.active {
        display: block;
    }

    @keyframes tabFadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Cards */
    .glass-card {
        background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 24px;
        box-shadow: 0 20px 40px -15px rgba(13, 148, 136, 0.03),
            0 1px 3px rgba(0, 0, 0, 0.02),
            inset 0 1px 0 rgba(255, 255, 255, 0.6);
        transition: all 0.4s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .glass-card:hover {
        transform: translateY(-4px);
        border-color: rgba(16, 185, 129, 0.3);
        box-shadow: 0 25px 45px -10px rgba(16, 185, 129, 0.08),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
    }

    /* Hero Panel (Optimized height for cockpit) */
    .hero-panel {
        background: linear-gradient(135deg, #0f172a 0%, #0d9488 100%);
        border-radius: 30px;
        padding: 2.25rem 2.5rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 15px 35px rgba(13, 148, 136, 0.15);
        margin-bottom: 2rem;
        animation: fadeInDown 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .hero-panel::before {
        content: '';
        position: absolute;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, transparent 70%);
        right: -30px;
        top: -30px;
        pointer-events: none;
        animation: glowFloat 8s infinite alternate ease-in-out;
    }

    /* Stats container inside hero */
    .stats-pill-container {
        display: flex;
        gap: 0.85rem;
        flex-wrap: wrap;
        margin-top: 1.25rem;
    }

    .hero-stat-pill {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 0.6rem 1.15rem;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        gap: 0.1rem;
        min-width: 110px;
        transition: var(--transition);
    }

    .hero-stat-pill:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.2);
    }

    /* Organic curved form container */
    .form-panel {
        border-radius: 24px;
        padding: 2rem;
    }

    /* Asymmetric Project Progress Grid */
    .progress-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.5rem;
    }

    .project-card {
        border-radius: 20px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        position: relative;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.6);
    }

    /* Circular Progress Indicator SVG */
    .circular-progress {
        width: 80px;
        height: 80px;
        transform: rotate(-90deg);
    }

    .circular-progress circle {
        fill: none;
        stroke-width: 7;
        stroke-linecap: round;
    }

    .circular-progress .bg-circle {
        stroke: rgba(13, 148, 136, 0.06);
    }

    .circular-progress .fg-circle {
        stroke: url(#progress-grad);
        transition: stroke-dashoffset 1s ease-in-out;
    }

    .progress-text {
        position: absolute;
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-primary);
        font-family: var(--font-sans);
    }

    /* Dashboard Evaluation Tables */
    .eval-grid-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    /* Scrollable lists */
    .subordinates-scroll-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        max-height: 230px;
        overflow-y: auto;
        padding-right: 0.25rem;
    }

    .timeline-scroll-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        max-height: 230px;
        overflow-y: auto;
        padding-right: 0.25rem;
        position: relative;
        padding-left: 1.25rem;
        border-left: 2px solid rgba(13, 148, 136, 0.15);
    }

    @keyframes glowFloat {
        0% {
            transform: translate(0, 0) scale(1);
        }

        100% {
            transform: translate(-20px, 15px) scale(1.1);
        }
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- ================= HERO PANEL ================= -->
<div class="hero-panel">
    <div style="max-width: 750px; position: relative; z-index: 2;">
        <span style="background: rgba(16, 185, 129, 0.18); color: #34d399; font-size: 0.75rem; font-weight: 800; padding: 0.35rem 0.85rem; border-radius: 30px; border: 1px solid rgba(16, 185, 129, 0.25); text-transform: uppercase; letter-spacing: 0.05em; display: inline-flex; align-items: center; gap: 0.35rem; margin-bottom: 0.85rem;">
            <i class="fa-solid fa-crown"></i> Portal Supervisor
        </span>
        <h1 style="font-size: 2.25rem; font-weight: 900; letter-spacing: -0.02em; line-height: 1.1; margin-bottom: 0.5rem;">
            Selamat Datang, <?= esc($cSurveyor) ?>
        </h1>
        <p style="color: #cbd5e1; font-size: 0.95rem; line-height: 1.5; font-weight: 500;">
            Kelola kualitas data survei fisik konstruksi, evaluasi kontribusi bawahan QC/Surveyor, dan konfigurasi otorisasi proyek di dalam satu dasbor kokpit terintegrasi.
        </p>

        <div class="stats-pill-container">
            <div class="hero-stat-pill">
                <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Total Proyek</span>
                <strong style="font-size: 1.35rem; font-weight: 700; color: #ffffff;"><?= count($projectProgress) ?></strong>
            </div>
            <div class="hero-stat-pill">
                <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Akun Bawahan</span>
                <strong style="font-size: 1.35rem; font-weight: 700; color: #ffffff;"><?= count($subordinates) ?></strong>
            </div>
            <div class="hero-stat-pill" style="border-color: rgba(139, 92, 246, 0.3); background: rgba(139, 92, 246, 0.05);">
                <span style="font-size: 0.7rem; color: #c084fc; font-weight: 600; text-transform: uppercase;">SLA Audit QC</span>
                <strong style="font-size: 1.35rem; font-weight: 700; color: #c084fc;"><?= $avgSlaHours ?> Jam</strong>
            </div>
            <div class="hero-stat-pill" style="border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.05);">
                <span style="font-size: 0.7rem; color: #34d399; font-weight: 600; text-transform: uppercase;">Log Terkini</span>
                <strong style="font-size: 1.35rem; font-weight: 700; color: #34d399;"><?= $activityLogTotal ?></strong>
            </div>
        </div>
    </div>
</div>

<!-- ================= SLIDING GLASSMORPHIC TAB NAVIGATION ================= -->
<div class="tab-navigation-wrapper">
    <div class="tab-navigation">
        <button class="tab-btn active" data-tab="tab-overview">
            <i class="fa-solid fa-chart-line"></i>
            <span>Kemajuan Proyek</span>
        </button>
        <button class="tab-btn" data-tab="tab-evaluation">
            <i class="fa-solid fa-users-gear"></i>
            <span>Evaluasi Kinerja</span>
        </button>
        <button class="tab-btn" data-tab="tab-management">
            <i class="fa-solid fa-user-plus"></i>
            <span>Manajemen Akun & Log</span>
        </button>
    </div>
</div>

<!-- ========================================================================= -->
<!-- TAB CONTENT 1: KEMAJUAN PROYEK OVERVIEW -->
<!-- ========================================================================= -->
<div class="tab-content active" id="tab-overview">
    <div style="margin-bottom: 1.25rem; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 1.2rem; font-weight: 700; border-left: 4px solid var(--accent-primary); padding-left: 0.75rem; color: var(--text-primary); margin: 0;">
            <i class="fa-solid fa-square-poll-vertical" style="color: var(--accent-primary);"></i> Status Kemajuan Audit Proyek
        </h3>
        <span style="font-size: 0.8rem; font-weight: 600; color: var(--text-secondary); background: rgba(255,255,255,0.5); padding: 0.25rem 0.75rem; border-radius: 20px; border: 1px solid var(--border-color);">
            Berdasarkan Persentase Data Terverifikasi (Approved)
        </span>
    </div>

    <div class="progress-grid">
        <?php foreach ($projectProgress as $proj) : ?>
            <div class="glass-card project-card">
                <!-- Gradient definition for SVG -->
                <svg style="width:0; height:0; position:absolute;">
                    <defs>
                        <linearGradient id="progress-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#0d9488" />
                            <stop offset="100%" stop-color="#10b981" />
                        </linearGradient>
                    </defs>
                </svg>

                <!-- Text Details -->
                <div style="flex: 1; min-width: 0;">
                    <span style="font-size: 0.7rem; font-weight: 800; color: var(--accent-primary); background: rgba(13,148,136,0.08); padding: 0.2rem 0.5rem; border-radius: 6px; border: 1px solid rgba(13,148,136,0.12); letter-spacing: 0.05em; display: inline-block; margin-bottom: 0.4rem;">
                        <?= esc($proj['project_code']) ?>
                    </span>
                    <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin: 0 0 0.4rem 0;" title="<?= esc($proj['project_name']) ?>">
                        <?= esc($proj['project_name']) ?>
                    </h4>

                    <div style="display: flex; gap: 0.75rem; font-size: 0.75rem; font-weight: 600; color: var(--text-secondary); margin-top: 0.5rem;">
                        <span title="Approved"><i class="fa-solid fa-circle-check" style="color: var(--success);"></i> <?= $proj['approved'] ?></span>
                        <span title="Pending"><i class="fa-solid fa-circle-notch fa-spin" style="color: #f59e0b;"></i> <?= $proj['pending'] ?></span>
                        <span title="Rejected"><i class="fa-solid fa-circle-xmark" style="color: var(--danger);"></i> <?= $proj['rejected'] ?></span>
                    </div>
                </div>

                <!-- Circular Progress Ring -->
                <div style="display: flex; align-items: center; justify-content: center; position: relative; width: 80px; height: 80px;">
                    <svg class="circular-progress">
                        <circle class="bg-circle" cx="40" cy="40" r="33" />
                        <circle class="fg-circle" cx="40" cy="40" r="33"
                            stroke-dasharray="207.2"
                            stroke-dashoffset="<?= 207.2 - (207.2 * $proj['percentage'] / 100) ?>" />
                    </svg>
                    <span class="progress-text"><?= $proj['percentage'] ?>%</span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ========================================================================= -->
<!-- TAB CONTENT 2: EVALUASI KINERJA BAWAHAN -->
<!-- ========================================================================= -->
<div class="tab-content" id="tab-evaluation">
    <div class="eval-grid-container">
        <!-- 2a. Kinerja Surveyor Lapangan -->
        <div class="glass-card" style="padding: 1.75rem; border-radius: 20px;">
            <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--accent-primary); border-bottom: 2px dashed rgba(13,148,136,0.12); padding-bottom: 0.6rem; margin: 0 0 1rem 0; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fa-solid fa-compass"></i> Kinerja Surveyor Lapangan
            </h4>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(0,0,0,0.06); color: var(--text-secondary); font-weight: 700;">
                            <th style="padding: 0.6rem 0.5rem;">Nama Surveyor</th>
                            <th style="padding: 0.6rem 0.5rem; text-align: center;">Total Input</th>
                            <th style="padding: 0.6rem 0.5rem; text-align: center;">Setuju</th>
                            <th style="padding: 0.6rem 0.5rem; text-align: center;">Tolak</th>
                            <th style="padding: 0.6rem 0.5rem; text-align: center;">Status Kinerja</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($surveyorStats)) : ?>
                            <tr>
                                <td colspan="5" style="padding: 2rem 0; text-align: center; color: var(--text-secondary);">Belum ada data input survei dari surveyor.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($surveyorStats as $row) : ?>
                                <?php
                                $perfLabel = 'Tidak Aktif';
                                $perfStyle = 'background: rgba(239, 68, 68, 0.05); color: #ef4444; border: 1px dashed rgba(239, 68, 68, 0.2); opacity: 0.7;';
                                if ($row['total_surveys'] > 2) {
                                    $perfLabel = 'Sangat Aktif';
                                    $perfStyle = 'background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.2);';
                                } elseif ($row['total_surveys'] > 0) {
                                    $perfLabel = 'Aktif';
                                    $perfStyle = 'background: rgba(13, 148, 136, 0.1); color: var(--accent-primary); border: 1px solid rgba(13, 148, 136, 0.2);';
                                }
                                ?>
                                <tr style="border-bottom: 1px solid rgba(0,0,0,0.04); font-weight: 600;">
                                    <td style="padding: 0.65rem 0.5rem; color: var(--text-primary);"><?= esc($row['surveyor_name'] ?: 'Anonim') ?></td>
                                    <td style="padding: 0.65rem 0.5rem; text-align: center; font-size: 0.95rem; color: var(--text-primary);"><?= $row['total_surveys'] ?></td>
                                    <td style="padding: 0.65rem 0.5rem; text-align: center; color: var(--success);"><?= (int)$row['approved_count'] ?></td>
                                    <td style="padding: 0.65rem 0.5rem; text-align: center; color: var(--danger);"><?= (int)$row['rejected_count'] ?></td>
                                    <td style="padding: 0.65rem 0.5rem; text-align: center;">
                                        <span class="badge" style="<?= $perfStyle ?> font-size: 0.65rem; text-transform: uppercase; font-weight: 700;"><?= $perfLabel ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2b. Kinerja Quality Control (QC) -->
        <div class="glass-card" style="padding: 1.75rem; border-radius: 20px;">
            <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--accent-secondary); border-bottom: 2px dashed rgba(16,185,129,0.12); padding-bottom: 0.6rem; margin: 0 0 1rem 0; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fa-solid fa-shield-halved"></i> Kinerja Quality Control (QC)
            </h4>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(0,0,0,0.06); color: var(--text-secondary); font-weight: 700;">
                            <th style="padding: 0.6rem 0.5rem;">Nama QC</th>
                            <th style="padding: 0.6rem 0.5rem; text-align: center;">Aksi Audit / Verifikasi</th>
                            <th style="padding: 0.6rem 0.5rem; text-align: center;">Nilai Evaluasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($qcLogs)) : ?>
                            <tr>
                                <td colspan="3" style="padding: 2rem 0; text-align: center; color: var(--text-secondary);">Belum ada riwayat aktivitas verifikasi dari QC.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($qcLogs as $row) : ?>
                                <?php
                                $perfLabel = 'Belum Mengaudit';
                                $perfStyle = 'background: rgba(239, 68, 68, 0.05); color: #ef4444; border: 1px dashed rgba(239, 68, 68, 0.2); opacity: 0.7;';
                                if ($row['total_actions'] > 5) {
                                    $perfLabel = 'Audit Tinggi';
                                    $perfStyle = 'background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.2);';
                                } elseif ($row['total_actions'] > 0) {
                                    $perfLabel = 'Audit Cukup';
                                    $perfStyle = 'background: rgba(13, 148, 136, 0.1); color: var(--accent-primary); border: 1px solid rgba(13, 148, 136, 0.2);';
                                }
                                ?>
                                <tr style="border-bottom: 1px solid rgba(0,0,0,0.04); font-weight: 600;">
                                    <td style="padding: 0.65rem 0.5rem; color: var(--text-primary);"><?= esc($row['user_fullname'] ?: 'Anonim') ?></td>
                                    <td style="padding: 0.65rem 0.5rem; text-align: center; font-size: 0.95rem; color: var(--text-primary);"><?= $row['total_actions'] ?></td>
                                    <td style="padding: 0.65rem 0.5rem; text-align: center;">
                                        <span class="badge" style="<?= $perfStyle ?> font-size: 0.65rem; text-transform: uppercase; font-weight: 700;"><?= $perfLabel ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- TAB CONTENT 3: MANAJEMEN AKUN & AUDIT LOG -->
<!-- ========================================================================= -->
<div class="tab-content" id="tab-management">
    <div class="mgmt-stack">
        <div class="glass-card" style="padding: 1.25rem 1.25rem 1.1rem; border-radius: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
                <div>
                    <h4 style="font-size: 1.05rem; font-weight: 800; color: var(--text-primary); margin: 0;">
                        <i class="fa-solid fa-sliders" style="color: var(--accent-primary); margin-right: 0.35rem;"></i> Pusat Manajemen
                    </h4>
                    <div style="margin-top: 0.25rem; font-size: 0.85rem; color: var(--text-secondary); font-weight: 600;">
                        Pilih modul untuk ditampilkan agar tampilan lebih rapi dan tidak berat.
                    </div>
                </div>
                <div class="mgmt-mini-meta">
                    <span><i class="fa-solid fa-users"></i> <?= count($subordinates) ?> akun</span>
                    <span><i class="fa-solid fa-list-check"></i> <?= $activityLogTotal ?> log</span>
                </div>
            </div>

            <div class="mgmt-nav">
                <a href="<?= base_url('supervisor/dashboard?m=reset') ?>" class="mgmt-nav-item <?= $management_section === 'reset' ? 'active' : '' ?>">
                    <div class="mgmt-icon"><i class="fa-solid fa-unlock-keyhole"></i></div>
                    <div>
                        <div class="mgmt-label">Reset Password</div>
                        <div class="mgmt-desc">Tinjau permintaan & reset manual</div>
                    </div>
                </a>
                <a href="<?= base_url('supervisor/dashboard?m=create') ?>" class="mgmt-nav-item <?= $management_section === 'create' ? 'active' : '' ?>">
                    <div class="mgmt-icon" style="background: rgba(168,85,247,0.10); border-color: rgba(168,85,247,0.18); color: #8b5cf6;">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <div class="mgmt-label">Tambah Akun</div>
                        <div class="mgmt-desc">Daftarkan QC / Surveyor baru</div>
                    </div>
                </a>
                <a href="<?= base_url('supervisor/dashboard?m=accounts') ?>" class="mgmt-nav-item <?= $management_section === 'accounts' ? 'active' : '' ?>">
                    <div class="mgmt-icon" style="background: rgba(59,130,246,0.10); border-color: rgba(59,130,246,0.18); color: #3b82f6;">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <div>
                        <div class="mgmt-label">Daftar Akun</div>
                        <div class="mgmt-desc">Lihat tim aktif & role</div>
                    </div>
                </a>
                <a href="<?= base_url('supervisor/dashboard?m=logs') ?>" class="mgmt-nav-item <?= $management_section === 'logs' ? 'active' : '' ?>">
                    <div class="mgmt-icon" style="background: rgba(16,185,129,0.10); border-color: rgba(16,185,129,0.18); color: #10b981;">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <div class="mgmt-label">Audit Log</div>
                        <div class="mgmt-desc">Riwayat aktivitas sistem</div>
                    </div>
                </a>
            </div>
        </div>

        <?php if ($management_section === 'reset') : ?>
            <div class="glass-card" style="padding: 1.5rem; border-radius: 20px;">
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary); margin: 0 0 1rem 0; border-bottom: 1px solid rgba(0,0,0,0.06); padding-bottom: 0.5rem;">
                    <i class="fa-solid fa-unlock-keyhole" style="color: var(--accent-primary); margin-right: 0.35rem;"></i> Permintaan Reset Password
                </h4>

                <?php if (session()->getFlashdata('reset_success')) : ?>
                    <div style="background: rgba(16, 185, 129, 0.12); backdrop-filter: blur(10px); border: 1px solid rgba(16, 185, 129, 0.25); padding: 0.85rem 1rem; border-radius: 12px; margin-bottom: 1rem; color: #16a34a; font-size: 0.85rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?= esc(session()->getFlashdata('reset_success')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('reset_errors')) : ?>
                    <div style="background: rgba(239, 68, 68, 0.12); backdrop-filter: blur(10px); border: 1px solid rgba(239, 68, 68, 0.25); padding: 0.85rem 1rem; border-radius: 12px; margin-bottom: 1rem;">
                        <h5 style="color: #ef4444; font-size: 0.8rem; font-weight: 800; text-transform: uppercase; margin: 0 0 0.35rem 0; display: flex; align-items: center; gap: 0.35rem;">
                            <i class="fa-solid fa-circle-exclamation"></i> Reset Gagal:
                        </h5>
                        <ul style="margin: 0; padding-left: 1.15rem; color: #f87171; font-size: 0.8rem; font-weight: 600; display: flex; flex-direction: column; gap: 0.15rem;">
                            <?php foreach ((array)session()->getFlashdata('reset_errors') as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (empty($passwordResetRequests)) : ?>
                    <div style="color: var(--text-secondary); font-size: 0.85rem; line-height: 1.5;">
                        Tidak ada permintaan reset yang pending.
                    </div>
                <?php else : ?>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <?php foreach ($passwordResetRequests as $i => $req) : ?>
                            <?php
                            $reqUsername = (string)($req['username'] ?? '');
                            $reqFullname = (string)($req['fullname'] ?? '');
                            $reqRole = (string)($req['role'] ?? '');
                            $reqAt = (string)($req['requested_at'] ?? '');
                            $pwId = 'rpw_' . $i;
                            ?>
                            <div style="background: rgba(255, 255, 255, 0.32); border: 1px solid rgba(255, 255, 255, 0.42); border-radius: 14px; padding: 0.85rem;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.75rem; flex-wrap: wrap;">
                                    <div style="min-width: 0; flex: 1;">
                                        <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                            <span style="font-size: 0.8rem; font-weight: 800; color: var(--text-primary);">@<?= esc($reqUsername) ?></span>
                                            <?php if ($reqRole !== '') : ?>
                                                <span class="badge" style="font-size: 0.6rem; font-weight: 800; text-transform: uppercase; padding: 0.12rem 0.4rem; border-radius: 6px; background: rgba(13,148,136,0.08); border: 1px solid rgba(13,148,136,0.18); color: var(--accent-primary);"><?= esc($reqRole) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($reqFullname !== '') : ?>
                                            <div style="margin-top: 0.25rem; font-size: 0.85rem; color: var(--text-primary); font-weight: 700; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= esc($reqFullname) ?>">
                                                <?= esc($reqFullname) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div style="margin-top: 0.25rem; display: flex; gap: 0.75rem; flex-wrap: wrap; font-size: 0.7rem; color: var(--text-secondary); font-weight: 600;">
                                            <?php if ($reqAt !== '') : ?>
                                                <span><i class="fa-regular fa-clock"></i> <?= esc(time_ago($reqAt)) ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($req['ip_address'])) : ?>
                                                <span><i class="fa-solid fa-network-wired"></i> <?= esc($req['ip_address']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <form action="<?= base_url('supervisor/users/reset-password') ?>" method="POST" style="margin-top: 0.75rem; display: grid; grid-template-columns: 1fr 1fr auto; gap: 0.6rem; align-items: end;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="username" value="<?= esc($reqUsername) ?>">

                                    <div class="form-group" style="margin: 0;">
                                        <label class="form-label" style="font-weight: 700; font-size: 0.75rem; margin: 0 0 0.25rem 0; display: block;">Password Baru</label>
                                        <div style="position: relative;">
                                            <input type="password" id="<?= esc($pwId) ?>_new" name="new_password" class="form-control" required style="border-radius: 10px; font-size: 0.85rem; padding: 0.6rem 2.25rem 0.6rem 0.75rem;">
                                            <button type="button" aria-label="Tampilkan/Sembunyikan password" onclick="toggleSupervisorPw('<?= esc($pwId) ?>_new', this)" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--text-secondary); padding: 6px; border-radius: 10px;">
                                                <i class="fa-regular fa-eye" data-eye="on"></i>
                                                <i class="fa-regular fa-eye-slash" data-eye="off" style="display:none;"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin: 0;">
                                        <label class="form-label" style="font-weight: 700; font-size: 0.75rem; margin: 0 0 0.25rem 0; display: block;">Konfirmasi</label>
                                        <div style="position: relative;">
                                            <input type="password" id="<?= esc($pwId) ?>_confirm" name="confirm_password" class="form-control" required style="border-radius: 10px; font-size: 0.85rem; padding: 0.6rem 2.25rem 0.6rem 0.75rem;">
                                            <button type="button" aria-label="Tampilkan/Sembunyikan password" onclick="toggleSupervisorPw('<?= esc($pwId) ?>_confirm', this)" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--text-secondary); padding: 6px; border-radius: 10px;">
                                                <i class="fa-regular fa-eye" data-eye="on"></i>
                                                <i class="fa-regular fa-eye-slash" data-eye="off" style="display:none;"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary" style="height: 42px; border-radius: 12px; padding: 0 0.95rem; font-weight: 800; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                                        <i class="fa-solid fa-key"></i>
                                        <span>Reset</span>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div style="margin-top: 1rem; border-top: 1px solid rgba(0,0,0,0.06); padding-top: 1rem;">
                    <div style="font-size: 0.8rem; color: var(--text-secondary); font-weight: 700; margin-bottom: 0.5rem;">
                        Reset Manual (berdasarkan username)
                    </div>
                    <form action="<?= base_url('supervisor/users/reset-password') ?>" method="POST" autocomplete="off" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 0.6rem; align-items: end;">
                        <?= csrf_field() ?>
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label" style="font-weight: 700; font-size: 0.75rem; margin: 0 0 0.25rem 0; display: block;">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="mis: budi.surveyor" required value="<?= old('username') ?>" style="border-radius: 10px; font-size: 0.85rem; padding: 0.6rem 0.75rem;">
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label" style="font-weight: 700; font-size: 0.75rem; margin: 0 0 0.25rem 0; display: block;">Password Baru</label>
                            <div style="position: relative;">
                                <input type="password" id="manual_reset_new" name="new_password" class="form-control" required style="border-radius: 10px; font-size: 0.85rem; padding: 0.6rem 2.25rem 0.6rem 0.75rem;">
                                <button type="button" aria-label="Tampilkan/Sembunyikan password" onclick="toggleSupervisorPw('manual_reset_new', this)" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--text-secondary); padding: 6px; border-radius: 10px;">
                                    <i class="fa-regular fa-eye" data-eye="on"></i>
                                    <i class="fa-regular fa-eye-slash" data-eye="off" style="display:none;"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label" style="font-weight: 700; font-size: 0.75rem; margin: 0 0 0.25rem 0; display: block;">Konfirmasi</label>
                            <div style="position: relative;">
                                <input type="password" id="manual_reset_confirm" name="confirm_password" class="form-control" required style="border-radius: 10px; font-size: 0.85rem; padding: 0.6rem 2.25rem 0.6rem 0.75rem;">
                                <button type="button" aria-label="Tampilkan/Sembunyikan password" onclick="toggleSupervisorPw('manual_reset_confirm', this)" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--text-secondary); padding: 6px; border-radius: 10px;">
                                    <i class="fa-regular fa-eye" data-eye="on"></i>
                                    <i class="fa-regular fa-eye-slash" data-eye="off" style="display:none;"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-secondary" style="height: 42px; border-radius: 12px; padding: 0 0.95rem; font-weight: 800; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            <span>Reset</span>
                        </button>
                    </form>
                </div>
            </div>

        <?php elseif ($management_section === 'create') : ?>

            <div class="glass-card form-panel">
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary); margin: 0 0 1rem 0; border-bottom: 1px solid rgba(0,0,0,0.06); padding-bottom: 0.5rem;">
                    <i class="fa-solid fa-user-plus" style="color: var(--accent-secondary); margin-right: 0.35rem;"></i> Daftarkan Akun QC / Surveyor Baru
                </h4>

                <?php if (session()->getFlashdata('errors')) : ?>
                    <div style="background: rgba(239, 68, 68, 0.12); backdrop-filter: blur(10px); border: 1px solid rgba(239, 68, 68, 0.25); padding: 0.85rem 1rem; border-radius: 12px; margin-bottom: 1.25rem;">
                        <h5 style="color: #ef4444; font-size: 0.8rem; font-weight: 800; text-transform: uppercase; margin: 0 0 0.35rem 0; display: flex; align-items: center; gap: 0.35rem;">
                            <i class="fa-solid fa-circle-exclamation"></i> Registrasi Gagal:
                        </h5>
                        <ul style="margin: 0; padding-left: 1.15rem; color: #f87171; font-size: 0.8rem; font-weight: 600; display: flex; flex-direction: column; gap: 0.15rem;">
                            <?php foreach ((array)session()->getFlashdata('errors') as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('supervisor/users/store') ?>" method="POST" autocomplete="off" style="display: flex; flex-direction: column; gap: 0.85rem;">
                    <?= csrf_field() ?>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="font-weight: 600; font-size: 0.85rem; margin-bottom: 0.3rem; display: block;"><i class="fa-regular fa-id-card"></i> Nama Lengkap</label>
                        <input type="text" name="fullname" class="form-control" placeholder="Nama Lengkap Karyawan" required value="<?= old('fullname') ?>" style="border-radius: 10px; font-size: 0.875rem; padding: 0.65rem 0.85rem;">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="font-weight: 600; font-size: 0.85rem; margin-bottom: 0.3rem; display: block;"><i class="fa-regular fa-user"></i> Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Username (misal: budi.surveyor)" required value="<?= old('username') ?>" style="border-radius: 10px; font-size: 0.875rem; padding: 0.65rem 0.85rem;">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="font-weight: 600; font-size: 0.85rem; margin-bottom: 0.3rem; display: block;"><i class="fa-solid fa-user-tag"></i> Peran (Role)</label>
                        <select name="role" class="form-control" required style="border-radius: 10px; font-size: 0.875rem; padding: 0.65rem 0.85rem;">
                            <option value="surveyor" <?= old('role') === 'surveyor' ? 'selected' : '' ?>>Surveyor Lapangan</option>
                            <option value="qc" <?= old('role') === 'qc' ? 'selected' : '' ?>>Quality Control (QC)</option>
                            <option value="supervisor" <?= old('role') === 'supervisor' ? 'selected' : '' ?>>Supervisor</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0.5rem;">
                        <label class="form-label" style="font-weight: 600; font-size: 0.85rem; margin-bottom: 0.3rem; display: block;"><i class="fa-solid fa-key"></i> Kata Sandi Awal</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required style="border-radius: 10px; font-size: 0.875rem; padding: 0.65rem 0.85rem;">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 12px; padding: 0.75rem; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; box-shadow: 0 8px 15px -4px rgba(13,148,136,0.3);">
                        <i class="fa-solid fa-circle-check"></i> Daftarkan Pengguna Baru
                    </button>
                </form>
            </div>

        <?php elseif ($management_section === 'accounts') : ?>

            <div class="glass-card" style="padding: 1.5rem; border-radius: 20px;">
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary); margin: 0 0 1rem 0; border-bottom: 1px solid rgba(0,0,0,0.06); padding-bottom: 0.5rem;">
                    <i class="fa-solid fa-users" style="color: var(--accent-primary); margin-right: 0.35rem;"></i> Bawahan Terdaftar (Active Team)
                </h4>

                <div class="subordinates-scroll-list">
                    <?php if (empty($subordinates)) : ?>
                        <p style="color: var(--text-secondary); font-size: 0.8rem; text-align: center; padding: 1rem 0; margin: 0;">Belum ada bawahan yang terdaftar.</p>
                    <?php else : ?>
                        <?php foreach ($subordinates as $sub) : ?>
                            <?php
                            $isQC = $sub['role'] === 'qc';
                            $isSupervisor = $sub['role'] === 'supervisor';
                            
                            $roleBadgeStyle = 'background: rgba(13, 148, 136, 0.1); color: var(--accent-primary); border: 1px solid rgba(13, 148, 136, 0.25);'; // Surveyor
                            $avatarGradient = 'linear-gradient(135deg, #0d9488 0%, #10b981 100%)';
                            $roleName = 'Surveyor';

                            if ($isQC) {
                                $roleBadgeStyle = 'background: rgba(168, 85, 247, 0.1); color: #8b5cf6; border: 1px solid rgba(168, 85, 247, 0.25);';
                                $avatarGradient = 'linear-gradient(135deg, #a855f7 0%, #7c3aed 100%)';
                                $roleName = 'QC';
                            } elseif ($isSupervisor) {
                                $roleBadgeStyle = 'background: rgba(245, 158, 11, 0.1); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.25);';
                                $avatarGradient = 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)';
                                $roleName = 'Supervisor';
                            }
                            ?>
                            <div style="background: rgba(255, 255, 255, 0.3); border: 1px solid rgba(255, 255, 255, 0.4); padding: 0.6rem 0.85rem; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; transition: all 0.3s;" onmouseover="this.style.background='rgba(255, 255, 255, 0.6)'; this.style.borderColor='rgba(13, 148, 136, 0.3)';" onmouseout="this.style.background='rgba(255, 255, 255, 0.3)'; this.style.borderColor='rgba(255, 255, 255, 0.4)';">
                                <div style="display: flex; align-items: center; gap: 0.6rem; min-width: 0; flex: 1;">
                                    <div style="width: 28px; height: 28px; border-radius: 50%; background: <?= $avatarGradient ?>; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #ffffff; font-size: 0.75rem; flex-shrink: 0;">
                                        <?= strtoupper(substr($sub['fullname'], 0, 2)) ?>
                                    </div>
                                    <div style="min-width: 0; flex: 1;">
                                        <h5 style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary); margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= esc($sub['fullname']) ?></h5>
                                        <span style="font-size: 0.7rem; color: var(--text-secondary); font-weight: 500;">@<?= esc($sub['username']) ?></span>
                                    </div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0;">
                                    <span class="badge" style="<?= $roleBadgeStyle ?> font-size: 0.6rem; font-weight: 800; text-transform: uppercase; padding: 0.15rem 0.4rem; border-radius: 5px;"><?= $roleName ?></span>
                                    <button type="button" class="btn btn-secondary btn-sm" style="padding: 0.25rem 0.5rem; border-radius: 6px; border-color: rgba(99, 102, 241, 0.3); color: #818cf8; display: inline-flex; align-items: center; justify-content: center;" onclick="editUser(<?= $sub['id'] ?>, '<?= esc($sub['fullname']) ?>', '<?= esc($sub['username']) ?>', '<?= esc($sub['role']) ?>')" title="Edit Akun">
                                        <i class="fa-solid fa-pen-to-square" style="font-size: 0.75rem;"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        <?php elseif ($management_section === 'logs') : ?>

            <div class="glass-card" style="padding: 1.5rem; border-radius: 20px;">
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary); margin: 0 0 1rem 0; border-bottom: 1px solid rgba(0,0,0,0.06); padding-bottom: 0.5rem;">
                    <i class="fa-solid fa-list-check" style="color: var(--accent-secondary); margin-right: 0.35rem;"></i> Audit Trail Terakhir
                </h4>

                <div class="timeline-scroll-list">
                    <?php if (empty($activityLogs)) : ?>
                        <p style="color: var(--text-secondary); font-size: 0.8rem; text-align: center; padding: 1rem 0; margin: 0;">Belum ada log aktivitas yang tercatat.</p>
                    <?php else : ?>
                        <?php foreach ($activityLogs as $log) : ?>
                            <?php
                            $badgeStyle = 'background: rgba(13,148,136,0.06); color: var(--accent-primary); border: 1px solid rgba(13,148,136,0.15);';
                            if ($log['action'] === 'login') {
                                $badgeStyle = 'background: rgba(16,185,129,0.06); color: #16a34a; border: 1px solid rgba(16,185,129,0.15);';
                            } elseif ($log['action'] === 'logout' || $log['action'] === 'delete') {
                                $badgeStyle = 'background: rgba(220,38,38,0.06); color: #dc2626; border: 1px solid rgba(220,38,38,0.15);';
                            } elseif ($log['action'] === 'approved') {
                                $badgeStyle = 'background: rgba(16,185,129,0.1); color: #16a34a; border: 1px solid rgba(16,185,129,0.25);';
                            } elseif ($log['action'] === 'create_user') {
                                $badgeStyle = 'background: rgba(168,85,247,0.1); color: #8b5cf6; border: 1px solid rgba(168,85,247,0.25);';
                            }
                            ?>
                            <div style="position: relative; display: flex; flex-direction: column; gap: 0.15rem;">
                                <span style="position: absolute; left: calc(-1.25rem - 5px); top: 4px; width: 8px; height: 8px; border-radius: 50%; background: #ffffff; border: 2px solid var(--accent-primary); box-shadow: 0 0 0 2px #f8fafc;"></span>

                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.4rem;">
                                    <div style="display: flex; align-items: center; gap: 0.4rem; min-width: 0; flex: 1;">
                                        <strong style="font-size: 0.8rem; color: var(--text-primary); text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="<?= esc($log['user_fullname'] ?? 'Sistem') ?>"><?= esc($log['user_fullname'] ?? 'Sistem') ?></strong>
                                        <span class="badge" style="<?= $badgeStyle ?> text-transform: uppercase; font-size: 0.6rem; padding: 0.05rem 0.25rem; border-radius: 4px;"><?= esc($log['action']) ?></span>
                                    </div>
                                </div>
                                <p style="font-size: 0.775rem; color: var(--text-secondary); line-height: 1.3; margin: 0;"><?= esc($log['description']) ?></p>
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.625rem; color: #94a3b8; margin-top: 0.1rem;">
                                    <span><?= time_ago($log['created_at']) ?></span>
                                    <span>IP: <?= esc($log['ip_address'] ?? 'N/A') ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if (isset($pager)) : ?>
                    <?= $pager->links('super_logs', 'default_simple') ?>
                <?php endif; ?>
            </div>

        <?php endif; ?>
    </div>
</div>

<style>
    .mgmt-stack {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .mgmt-mini-meta {
        display: inline-flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.5rem 0.75rem;
        border-radius: 14px;
        border: 1px solid rgba(0, 0, 0, 0.06);
        background: rgba(255, 255, 255, 0.55);
        color: var(--text-secondary);
        font-weight: 700;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .mgmt-mini-meta i {
        color: var(--accent-primary);
        margin-right: 0.25rem;
    }

    .mgmt-nav {
        margin-top: 1rem;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .mgmt-nav-item {
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 0.9rem;
        border-radius: 16px;
        border: 1px solid rgba(0, 0, 0, 0.06);
        background: rgba(255, 255, 255, 0.45);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        color: var(--text-primary);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6);
        min-height: 74px;
    }

    .mgmt-nav-item:hover {
        transform: translateY(-2px);
        background: rgba(255, 255, 255, 0.65);
        border-color: rgba(13, 148, 136, 0.20);
        box-shadow: 0 12px 24px -14px rgba(13, 148, 136, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.7);
    }

    .mgmt-nav-item.active {
        border-color: rgba(13, 148, 136, 0.32);
        background: linear-gradient(135deg, rgba(13, 148, 136, 0.12) 0%, rgba(255, 255, 255, 0.62) 60%);
        box-shadow: 0 16px 30px -18px rgba(13, 148, 136, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.75);
    }

    .mgmt-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(13, 148, 136, 0.18);
        background: rgba(13, 148, 136, 0.08);
        color: var(--accent-primary);
        flex-shrink: 0;
        font-size: 1rem;
    }

    .mgmt-label {
        font-weight: 900;
        font-size: 0.9rem;
        letter-spacing: -0.01em;
        line-height: 1.15;
    }

    .mgmt-desc {
        margin-top: 0.18rem;
        font-weight: 600;
        font-size: 0.78rem;
        color: var(--text-secondary);
        line-height: 1.25;
    }

    /* Custom Scrollbars for Cockpit widgets */
    .subordinates-scroll-list::-webkit-scrollbar,
    .timeline-scroll-list::-webkit-scrollbar {
        width: 5px;
    }

    .subordinates-scroll-list::-webkit-scrollbar-track,
    .timeline-scroll-list::-webkit-scrollbar-track {
        background: transparent;
    }

    .subordinates-scroll-list::-webkit-scrollbar-thumb,
    .timeline-scroll-list::-webkit-scrollbar-thumb {
        background: rgba(156, 163, 175, 0.25);
        border-radius: 10px;
    }

    .subordinates-scroll-list::-webkit-scrollbar-thumb:hover,
    .timeline-scroll-list::-webkit-scrollbar-thumb:hover {
        background: rgba(156, 163, 175, 0.45);
    }

    @media (max-width: 992px) {
        .eval-grid-container {
            grid-template-columns: 1fr !important;
        }
    }

    @media (max-width: 1100px) {
        .mgmt-nav {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .mgmt-nav {
            grid-template-columns: 1fr;
        }

        .mgmt-mini-meta {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<!-- JS Tab System Controller -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const targetTab = this.getAttribute('data-tab');

                // Deactivate all
                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));

                // Activate current
                this.classList.add('active');
                const targetEl = document.getElementById(targetTab);
                if (targetEl) {
                    targetEl.classList.add('active');
                }
            });
        });

        const params = new URLSearchParams(window.location.search);
        const shouldFocusManagement =
            params.get('m') !== null ||
            params.get('page_super_logs') !== null ||
            <?= session()->getFlashdata('errors') ? 'true' : 'false' ?> ||
            <?= session()->getFlashdata('reset_errors') ? 'true' : 'false' ?> ||
            <?= session()->getFlashdata('reset_success') ? 'true' : 'false' ?>;

        if (shouldFocusManagement) {
            const managementTabBtn = document.querySelector('.tab-btn[data-tab="tab-management"]');
            if (managementTabBtn) {
                managementTabBtn.click();
            }
        }
    });

    function toggleSupervisorPw(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input || !btn) return;

        const nextType = input.type === 'password' ? 'text' : 'password';
        input.type = nextType;

        const eyeOn = btn.querySelector('[data-eye="on"]');
        const eyeOff = btn.querySelector('[data-eye="off"]');
        if (eyeOn && eyeOff) {
            const showOn = nextType === 'password';
            eyeOn.style.display = showOn ? '' : 'none';
            eyeOff.style.display = showOn ? 'none' : '';
        }
    }

    function editUser(id, fullname, username, role) {
        Swal.fire({
            title: 'Edit Akun Pengguna',
            html: `
                <div style="text-align: left;">
                    <label style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.35rem; display: block; color: var(--text-primary);">Nama Lengkap *</label>
                    <input id="swal-fullname" class="swal2-input" placeholder="Nama Lengkap" value="${fullname}" style="margin: 0 0 1.25rem 0; width: 100%; box-sizing: border-box; font-size: 0.9rem; height: 42px; border-radius: 8px;">
                    <label style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.35rem; display: block; color: var(--text-primary);">Username *</label>
                    <input id="swal-username" class="swal2-input" placeholder="Username" value="${username}" style="margin: 0 0 1.25rem 0; width: 100%; box-sizing: border-box; font-size: 0.9rem; height: 42px; border-radius: 8px;">
                    <label style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.35rem; display: block; color: var(--text-primary);">Peran (Role) *</label>
                    <select id="swal-role" class="swal2-input" style="margin: 0; width: 100%; box-sizing: border-box; font-size: 0.9rem; height: 42px; border-radius: 8px;">
                        <option value="surveyor" ${role === 'surveyor' ? 'selected' : ''}>Surveyor Lapangan</option>
                        <option value="qc" ${role === 'qc' ? 'selected' : ''}>Quality Control (QC)</option>
                        <option value="supervisor" ${role === 'supervisor' ? 'selected' : ''}>Supervisor</option>
                    </select>
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Simpan Perubahan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#0d9488',
            cancelButtonColor: '#64748b',
            preConfirm: () => {
                const newFullname = document.getElementById('swal-fullname').value.trim();
                const newUsername = document.getElementById('swal-username').value.trim();
                const newRole = document.getElementById('swal-role').value;
                if (!newFullname || !newUsername || !newRole) {
                    Swal.showValidationMessage('Semua kolom wajib diisi!');
                    return false;
                }
                return { fullname: newFullname, username: newUsername, role: newRole };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `<?= base_url('supervisor/users/update/') ?>${id}`;
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '<?= csrf_token() ?>';
                csrfInput.value = '<?= csrf_hash() ?>';
                form.appendChild(csrfInput);

                const nameInput = document.createElement('input');
                nameInput.type = 'hidden';
                nameInput.name = 'fullname';
                nameInput.value = result.value.fullname;
                form.appendChild(nameInput);

                const usernameInput = document.createElement('input');
                usernameInput.type = 'hidden';
                usernameInput.name = 'username';
                usernameInput.value = result.value.username;
                form.appendChild(usernameInput);

                const roleInput = document.createElement('input');
                roleInput.type = 'hidden';
                roleInput.name = 'role';
                roleInput.value = result.value.role;
                form.appendChild(roleInput);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>

<?= $this->endSection() ?>