<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$currentRole ??= null;
$currentSurveyor ??= null;
$currentSurveyorDisplay = is_string($currentSurveyor) ? $currentSurveyor : '';

$surveys = isset($surveys) && is_array($surveys) ? $surveys : [];
$stats = isset($stats) && is_array($stats) ? $stats : [];
$projectsList = isset($projectsList) && is_array($projectsList) ? $projectsList : [];
$surveyorsList = isset($surveyorsList) && is_array($surveyorsList) ? $surveyorsList : [];
$chart_status = isset($chart_status) && is_array($chart_status) ? $chart_status : [];
$chart_surveyors = isset($chart_surveyors) && is_array($chart_surveyors) ? $chart_surveyors : [];
$chart_surveyors_all = isset($chart_surveyors_all) && is_array($chart_surveyors_all) ? $chart_surveyors_all : [];
$chart_surveyors_top_n = isset($chart_surveyors_top_n) ? (int) $chart_surveyors_top_n : 5;
$surveyor_submit_stats = isset($surveyor_submit_stats) && is_array($surveyor_submit_stats) ? $surveyor_submit_stats : ['total' => 0, 'lapangan' => 0, 'leica' => 0, 'pancang' => 0];
$chart_surveyor_types = isset($chart_surveyor_types) && is_array($chart_surveyor_types) ? $chart_surveyor_types : [];
$pager ??= null;
?>

<!-- Load chart.js from CDN -->
<?php if ($currentRole === 'qc' || $currentRole === 'surveyor') : ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php endif; ?>

<?php if ($currentRole === 'qc') : ?>
    <style>
        .qc-survey-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        @media (min-width: 1024px) {
            .qc-survey-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (min-width: 1280px) {
            .qc-survey-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .qc-survey-card {
            min-height: 190px;
            padding: 1rem;
        }

        .qc-survey-card .qc-card-title {
            font-size: 1.05rem;
            line-height: 1.35;
            margin-bottom: 0.6rem;
        }

        .qc-survey-card .qc-meta {
            font-size: 0.72rem;
        }

        .qc-survey-card .qc-badges .badge {
            font-size: 0.7rem;
        }

        .qc-survey-pager nav ul {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-top: 1.25rem;
        }

        .qc-survey-pager nav ul li {
            margin: 0;
        }
    </style>
<?php endif; ?>

<?php if ($currentRole === 'surveyor') : ?>
    <style>
        .surveyor-overview-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        @media (max-width: 1200px) {
            .surveyor-overview-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .surveyor-overview-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
<?php endif; ?>

<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <h1 class="page-title" style="background: var(--accent-gradient); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <?= $currentRole === 'qc' ? 'Dashboard Pemantauan QC' : 'Dashboard Surveyor: ' . esc($currentSurveyorDisplay) ?>
        </h1>
        <p class="page-subtitle">
            <?= $currentRole === 'qc'
                ? 'Pantau kontribusi surveyor lapangan dan lakukan verifikasi kualitas data hasil survei'
                : 'Kelola dan lihat data hasil survei proyek lapangan yang telah Anda inputkan' ?>
        </p>
    </div>

    <?php if ($currentRole === 'surveyor') : ?>
        <a href="<?= base_url('survey/create') ?>" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Input Survei Baru
        </a>
    <?php endif; ?>
</div>

<!-- ================= QC STATS PANEL & CHARTS ================= -->
<?php if ($currentRole === 'qc' && !empty($stats)) : ?>
    <!-- Premium Stats Grid -->
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); margin-bottom: 2.5rem; gap: 1.25rem;">
        <!-- Card 1: Total -->
        <div class="card" style="padding: 1.25rem; background: rgba(99, 102, 241, 0.08); border-color: rgba(99, 102, 241, 0.2); display: flex; align-items: center; gap: 1rem;">
            <div style="background: rgba(99, 102, 241, 0.15); color: var(--accent-primary); padding: 0.75rem; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="9" y1="9" x2="15" y2="9"></line>
                    <line x1="9" y1="13" x2="15" y2="13"></line>
                    <line x1="9" y1="17" x2="13" y2="17"></line>
                </svg>
            </div>
            <div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Total Survei</p>
                <h3 style="font-size: 1.75rem; font-weight: 700; color: var(--text-primary); margin-top: 0.1rem;"><?= $stats['total_surveys'] ?></h3>
            </div>
        </div>

        <!-- Card 2: Pending -->
        <div class="card" style="padding: 1.25rem; background: rgba(245, 158, 11, 0.08); border-color: rgba(245, 158, 11, 0.2); display: flex; align-items: center; gap: 1rem;">
            <div style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; padding: 0.75rem; border-radius: 12px; display: flex; align-items: center; justify-content: center; position: relative;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <?php if ($stats['pending_surveys'] > 0) : ?>
                    <span style="position: absolute; top: -2px; right: -2px; width: 8px; height: 8px; background: #f59e0b; border-radius: 50%; box-shadow: 0 0 8px #f59e0b; animation: pulse 1.5s infinite;"></span>
                <?php endif; ?>
            </div>
            <div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Pending Review</p>
                <h3 style="font-size: 1.75rem; font-weight: 700; color: #f59e0b; margin-top: 0.1rem;"><?= $stats['pending_surveys'] ?></h3>
            </div>
        </div>

        <!-- Card 3: Approved -->
        <div class="card" style="padding: 1.25rem; background: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.2); display: flex; align-items: center; gap: 1rem;">
            <div style="background: rgba(16, 185, 129, 0.15); color: var(--success); padding: 0.75rem; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Disetujui (Approved)</p>
                <h3 style="font-size: 1.75rem; font-weight: 700; color: var(--success); margin-top: 0.1rem;"><?= $stats['approved_surveys'] ?></h3>
            </div>
        </div>

        <!-- Card 4: Rejected -->
        <div class="card" style="padding: 1.25rem; background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.2); display: flex; align-items: center; gap: 1rem;">
            <div style="background: rgba(239, 68, 68, 0.15); color: var(--danger); padding: 0.75rem; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            <div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Ditolak (Rejected)</p>
                <h3 style="font-size: 1.75rem; font-weight: 700; color: var(--danger); margin-top: 0.1rem;"><?= $stats['rejected_surveys'] ?></h3>
            </div>
        </div>

        <!-- Card 5: Images -->
        <div class="card" style="padding: 1.25rem; background: rgba(168, 85, 247, 0.08); border-color: rgba(168, 85, 247, 0.2); display: flex; align-items: center; gap: 1rem;">
            <div style="background: rgba(168, 85, 247, 0.15); color: var(--accent-secondary); padding: 0.75rem; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                    <circle cx="12" cy="13" r="4"></circle>
                </svg>
            </div>
            <div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Total Berkas</p>
                <h3 style="font-size: 1.75rem; font-weight: 700; color: var(--accent-secondary); margin-top: 0.1rem;"><?= $stats['total_images'] ?></h3>
            </div>
        </div>
    </div>

    <!-- Visual Grafik Panel -->
    <div class="grid" style="grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 3rem;">
        <!-- Grafik 1: Status Review (Donut) -->
        <div class="card" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 320px; padding: 1.5rem;">
            <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1.25rem; align-self: flex-start; border-left: 3px solid var(--accent-primary); padding-left: 0.5rem;">Status Review Survei</h4>
            <div style="width: 100%; max-width: 220px; height: 220px;">
                <canvas id="chartStatusCanvas"></canvas>
            </div>
        </div>

        <!-- Grafik 2: Kontribusi Surveyor -->
        <div class="card" style="display: flex; flex-direction: column; min-height: 320px; padding: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; margin-bottom: 0.35rem;">
                <h4 style="font-size: 1rem; font-weight: 600; margin: 0; border-left: 3px solid var(--accent-secondary); padding-left: 0.5rem;">Kontribusi Surveyor (Top <?= $chart_surveyors_top_n ?> + Lainnya)</h4>
                <span style="font-size: 0.75rem; color: var(--text-secondary);">Chart diringkas agar tetap terbaca.</span>
            </div>
            <div style="width: 100%; height: 240px; position: relative;">
                <canvas id="chartSurveyorsCanvas"></canvas>
            </div>

            <?php if (!empty($chart_surveyors_all)) : ?>
                <div style="margin-top: 1rem; border-top: 1px solid var(--border-color); padding-top: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 0.75rem;">
                        <strong style="font-size: 0.85rem; color: var(--text-primary);">Daftar Surveyor</strong>
                        <input id="qc-surveyor-search" type="text" class="form-control" placeholder="Cari nama..." style="max-width: 240px; font-size: 0.85rem; padding: 0.45rem 0.65rem; border-radius: 10px;">
                    </div>

                    <div style="max-height: 170px; overflow: auto; border: 1px solid var(--border-color); border-radius: 12px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th style="text-align: left; font-size: 0.75rem; color: var(--text-secondary); font-weight: 700; padding: 0.6rem 0.75rem; border-bottom: 1px solid var(--border-color);">Surveyor</th>
                                    <th style="text-align: right; font-size: 0.75rem; color: var(--text-secondary); font-weight: 700; padding: 0.6rem 0.75rem; border-bottom: 1px solid var(--border-color);">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody id="qc-surveyor-table-body">
                                <?php foreach ($chart_surveyors_all as $name => $count) : ?>
                                    <tr data-name="<?= esc(strtolower($name)) ?>">
                                        <td style="padding: 0.55rem 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 0.85rem; color: var(--text-primary);"><?= esc($name) ?></td>
                                        <td style="padding: 0.55rem 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 0.85rem; text-align: right; color: var(--text-primary); font-weight: 700;"><?= (int) $count ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>



    <!-- Pulsing keyframes for pending marker -->
    <style>
        @keyframes pulse {
            0% {
                transform: scale(0.95);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.2);
                opacity: 1;
            }

            100% {
                transform: scale(0.95);
                opacity: 0.5;
            }
        }
    </style>
<?php endif; ?>

<?php if ($currentRole === 'surveyor') : ?>
    <div class="surveyor-overview-row">
        <div class="card" style="padding: 1.1rem 1.15rem; background: rgba(255, 255, 255, 0.82); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border-color: rgba(14, 165, 233, 0.22); display: flex; align-items: center; gap: 0.9rem; min-height: 112px;">
            <div style="background: rgba(14, 165, 233, 0.12); color: #0ea5e9; padding: 0.7rem; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="17 8 12 3 7 8"></polyline>
                    <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
            </div>
            <div style="min-width: 0;">
                <p style="color: var(--text-secondary); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700;">Submit Lapangan</p>
                <h3 style="font-size: 1.65rem; font-weight: 800; color: #0ea5e9; margin-top: 0.15rem; line-height: 1;"><?= (int) ($surveyor_submit_stats['lapangan'] ?? 0) ?></h3>
            </div>
        </div>

        <div class="card" style="padding: 1.1rem 1.15rem; background: rgba(255, 255, 255, 0.82); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border-color: rgba(20, 184, 166, 0.22); display: flex; align-items: center; gap: 0.9rem; min-height: 112px;">
            <div style="background: rgba(20, 184, 166, 0.12); color: #14b8a6; padding: 0.7rem; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <path d="M7 8h10"></path>
                    <path d="M7 12h10"></path>
                    <path d="M7 16h6"></path>
                </svg>
            </div>
            <div style="min-width: 0;">
                <p style="color: var(--text-secondary); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700;">Submit Leica</p>
                <h3 style="font-size: 1.65rem; font-weight: 800; color: #14b8a6; margin-top: 0.15rem; line-height: 1;"><?= (int) ($surveyor_submit_stats['leica'] ?? 0) ?></h3>
            </div>
        </div>

        <div class="card" style="padding: 1.1rem 1.15rem; background: rgba(255, 255, 255, 0.82); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border-color: rgba(139, 92, 246, 0.22); display: flex; align-items: center; gap: 0.9rem; min-height: 112px;">
            <div style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6; padding: 0.7rem; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7h18"></path>
                    <path d="M6 7v14"></path>
                    <path d="M18 7v14"></path>
                    <path d="M6 11h12"></path>
                    <path d="M6 15h12"></path>
                </svg>
            </div>
            <div style="min-width: 0;">
                <p style="color: var(--text-secondary); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700;">Submit Pancang</p>
                <h3 style="font-size: 1.65rem; font-weight: 800; color: #8b5cf6; margin-top: 0.15rem; line-height: 1;"><?= (int) ($surveyor_submit_stats['pancang'] ?? 0) ?></h3>
            </div>
        </div>

        <div class="card" style="padding: 1.1rem 1.15rem; background: rgba(255, 255, 255, 0.82); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border-color: rgba(2, 132, 199, 0.16); min-height: 112px; display: flex; flex-direction: column; justify-content: space-between;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; gap: 1rem; margin-bottom: 0.6rem;">
                <div>
                    <div style="font-size: 0.78rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700;">Total Submit</div>
                    <div style="font-size: 1.25rem; font-weight: 800; color: var(--text-primary); margin-top: 0.1rem; line-height: 1;"><?= (int) ($surveyor_submit_stats['total'] ?? 0) ?></div>
                </div>
                <div style="font-size: 0.75rem; color: var(--text-secondary); white-space: nowrap;">Komposisi</div>
            </div>
            <div style="width: 100%; height: 86px; position: relative;">
                <canvas id="chartSurveyorTypesCanvas"></canvas>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- ================= LOWER CONTAINER: DATA SURVEI & TIMELINE LOG ================= -->
<div class="dashboard-lower-grid" style="display: grid; grid-template-columns: <?= ($currentRole === 'qc') ? '2.2fr 1fr' : '1fr' ?>; gap: 1.5rem; align-items: start; margin-top: 1rem;">
    <!-- LEFT COLUMN: Saring Proyek & Daftar Survei -->
    <div>
        <!-- ================= SARI BERKAS PROJECT ID (QC ONLY) ================= -->
        <?php if ($currentRole === 'qc' && !empty($projectsList)) : ?>
            <form action="<?= base_url('/') ?>" method="get" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; background: var(--bg-card); border: 1px solid var(--border-color); padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 2rem;">
                <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary); display: flex; align-items: center; gap: 0.35rem; min-width: 130px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                    </svg>
                    Filter QC:
                </div>
                <div style="flex: 1; min-width: 220px; max-width: 320px;">
                    <select name="project_id" class="form-control select2" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="">-- Tampilkan Semua Proyek --</option>
                        <?php foreach ($projectsList as $proj) : ?>
                            <option value="<?= $proj['id'] ?>" <?= (isset($_GET['project_id']) && $_GET['project_id'] == $proj['id']) ? 'selected' : '' ?>>
                                <?= esc($proj['project_id']) ?> - <?= esc($proj['project_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="min-width: 170px;">
                    <select name="status" class="form-control" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="">-- Semua Status --</option>
                        <option value="Pending" <?= (isset($_GET['status']) && $_GET['status'] === 'Pending') ? 'selected' : '' ?>>Pending</option>
                        <option value="Approved" <?= (isset($_GET['status']) && $_GET['status'] === 'Approved') ? 'selected' : '' ?>>Approved</option>
                        <option value="Rejected" <?= (isset($_GET['status']) && $_GET['status'] === 'Rejected') ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>

                <div style="min-width: 170px;">
                    <select name="type" class="form-control" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="">-- Semua Tipe --</option>
                        <option value="lapangan" <?= (isset($_GET['type']) && $_GET['type'] === 'lapangan') ? 'selected' : '' ?>>Lapangan</option>
                        <option value="pancang" <?= (isset($_GET['type']) && $_GET['type'] === 'pancang') ? 'selected' : '' ?>>Pancang</option>
                        <option value="leica" <?= (isset($_GET['type']) && $_GET['type'] === 'leica') ? 'selected' : '' ?>>Leica</option>
                    </select>
                </div>

                <div style="min-width: 200px;">
                    <select name="surveyor_name" class="form-control select2" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="">-- Semua Surveyor --</option>
                        <?php if (!empty($surveyorsList)) : ?>
                            <?php foreach ($surveyorsList as $name) : ?>
                                <option value="<?= esc($name) ?>" <?= (isset($_GET['surveyor_name']) && $_GET['surveyor_name'] === $name) ? 'selected' : '' ?>>
                                    <?= esc($name) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div style="min-width: 170px;">
                    <select name="sort" class="form-control" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="newest" <?= (!isset($_GET['sort']) || $_GET['sort'] === 'newest') ? 'selected' : '' ?>>Terbaru</option>
                        <option value="oldest" <?= (isset($_GET['sort']) && $_GET['sort'] === 'oldest') ? 'selected' : '' ?>>Terlama</option>
                    </select>
                </div>

                <label style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); padding: 0.25rem 0.4rem; border-radius: 8px;">
                    <input type="checkbox" name="aging" value="1" onchange="this.form.submit()" <?= (!empty($_GET['aging'])) ? 'checked' : '' ?> style="accent-color: #f59e0b;">
                    Aging 24h+
                </label>

                <?php if (!empty($_GET['project_id'])) : ?>
                    <a href="<?= base_url('/') ?>" class="btn btn-secondary btn-sm" style="padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600;">Reset Filter</a>
                <?php elseif (!empty($_GET['status']) || !empty($_GET['type']) || !empty($_GET['surveyor_name']) || !empty($_GET['sort']) || !empty($_GET['aging'])) : ?>
                    <a href="<?= base_url('/') ?>" class="btn btn-secondary btn-sm" style="padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600;">Reset Filter</a>
                <?php endif; ?>
            </form>
        <?php endif; ?>

        <?php if ($currentRole === 'surveyor' && !empty($projectsList)) : ?>
            <form action="<?= base_url('/') ?>" method="get" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; background: var(--bg-card); border: 1px solid var(--border-color); padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 2rem;">
                <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary); display: flex; align-items: center; gap: 0.35rem; min-width: 150px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                        <rect x="3" y="3" width="7" height="9"></rect>
                        <rect x="14" y="3" width="7" height="5"></rect>
                        <rect x="14" y="12" width="7" height="9"></rect>
                        <rect x="3" y="16" width="7" height="5"></rect>
                    </svg>
                    Filter Surveyor:
                </div>
                <div style="flex: 1; min-width: 220px; max-width: 320px;">
                    <select name="project_id" class="form-control select2" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="">-- Semua Proyek --</option>
                        <?php foreach ($projectsList as $proj) : ?>
                            <option value="<?= $proj['id'] ?>" <?= (isset($_GET['project_id']) && $_GET['project_id'] == $proj['id']) ? 'selected' : '' ?>>
                                <?= esc($proj['project_id']) ?> - <?= esc($proj['project_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="min-width: 170px;">
                    <select name="status" class="form-control" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="">-- Semua Status --</option>
                        <option value="Draft" <?= (isset($_GET['status']) && $_GET['status'] === 'Draft') ? 'selected' : '' ?>>Draft</option>
                        <option value="Pending" <?= (isset($_GET['status']) && $_GET['status'] === 'Pending') ? 'selected' : '' ?>>Pending</option>
                        <option value="Approved" <?= (isset($_GET['status']) && $_GET['status'] === 'Approved') ? 'selected' : '' ?>>Approved</option>
                        <option value="Rejected" <?= (isset($_GET['status']) && $_GET['status'] === 'Rejected') ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>

                <div style="min-width: 170px;">
                    <select name="type" class="form-control" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="">-- Semua Tipe --</option>
                        <option value="lapangan" <?= (isset($_GET['type']) && $_GET['type'] === 'lapangan') ? 'selected' : '' ?>>Lapangan</option>
                        <option value="pancang" <?= (isset($_GET['type']) && $_GET['type'] === 'pancang') ? 'selected' : '' ?>>Pancang</option>
                        <option value="leica" <?= (isset($_GET['type']) && $_GET['type'] === 'leica') ? 'selected' : '' ?>>Leica</option>
                    </select>
                </div>

                <div style="min-width: 170px;">
                    <select name="sort" class="form-control" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                        <option value="newest" <?= (!isset($_GET['sort']) || $_GET['sort'] === 'newest') ? 'selected' : '' ?>>Terbaru</option>
                        <option value="oldest" <?= (isset($_GET['sort']) && $_GET['sort'] === 'oldest') ? 'selected' : '' ?>>Terlama</option>
                    </select>
                </div>

                <?php if (!empty($_GET['project_id']) || !empty($_GET['status']) || !empty($_GET['type']) || !empty($_GET['sort'])) : ?>
                    <a href="<?= base_url('/') ?>" class="btn btn-secondary btn-sm" style="padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600;">Reset Filter</a>
                <?php endif; ?>
            </form>
        <?php endif; ?>

        <!-- ================= LIST DATA SURVEI ================= -->
        <div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1.35rem; font-weight: 600; border-left: 4px solid var(--accent-primary); padding-left: 0.75rem;">
                <?= $currentRole === 'qc' ? 'Seluruh Data Survei Masuk' : 'Daftar Survei Saya' ?>
            </h3>
            <span style="font-size: 0.85rem; color: var(--text-secondary); background: rgba(255,255,255,0.03); border: 1px solid var(--border-color); padding: 0.25rem 0.75rem; border-radius: 20px;">
                Ditemukan: <strong><?= isset($pager) ? $pager->getTotal('surveys') : count($surveys) ?></strong> Data
            </span>
        </div>

        <?php if (empty($surveys)) : ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="9" y1="9" x2="15" y2="9"></line>
                        <line x1="9" y1="13" x2="15" y2="13"></line>
                        <line x1="9" y1="17" x2="13" y2="17"></line>
                    </svg>
                </div>
                <h3 class="card-title" style="margin-bottom: 0.5rem;">Tidak Ada Data Survei</h3>
                <p class="empty-text">
                    <?= $currentRole === 'qc'
                        ? 'Belum ada surveyor yang memasukkan data survei proyek lapangan.'
                        : 'Anda belum memasukkan data survei lapangan. Klik tombol di kanan atas untuk memulai.' ?>
                </p>
                <?php if ($currentRole === 'surveyor') : ?>
                    <a href="<?= base_url('survey/create') ?>" class="btn btn-primary">Input Data Sekarang</a>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <div class="grid <?= $currentRole === 'qc' ? 'qc-survey-grid' : '' ?>">
                <?php foreach ($surveys as $survey) : ?>
                    <div class="card <?= $currentRole === 'qc' ? 'qc-survey-card' : '' ?>" style="display: flex; flex-direction: column; justify-content: space-between; <?= $currentRole === 'qc' ? '' : 'min-height: 220px;' ?> transition: var(--transition); overflow: visible;">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: <?= $currentRole === 'qc' ? '0.55rem' : '0.75rem' ?>;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div class="card-meta" style="margin-bottom: 0;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <span class="<?= $currentRole === 'qc' ? 'qc-meta' : '' ?>"><?= date('d M Y', strtotime($survey['survey_date'])) ?></span>
                                    </div>
                                    <div class="<?= $currentRole === 'qc' ? 'qc-meta' : '' ?>" style="font-size: 0.75rem; color: var(--text-secondary); display: flex; align-items: center; gap: 0.25rem;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.7;">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                        <span>Diinput: <?= date('d/m/Y H:i', strtotime($survey['created_at'])) ?> (<?= time_ago($survey['created_at']) ?>)</span>
                                    </div>
                                </div>

                                <!-- Review Status Badge -->
                                <?php
                                $statusClass = 'badge-info';
                                $statusStyle = 'background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);';
                                if ($survey['status'] === 'Approved') {
                                    $statusStyle = 'background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);';
                                } elseif ($survey['status'] === 'Draft') {
                                    $statusStyle = 'background: rgba(100, 116, 139, 0.10); color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.25);';
                                } elseif ($survey['status'] === 'Rejected') {
                                    $statusStyle = 'background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3);';
                                }

                                $createdAtTs = strtotime($survey['created_at'] ?? '');
                                $ageHours = $createdAtTs ? ((time() - $createdAtTs) / 3600) : 0;
                                $isAging = $survey['status'] === 'Pending' && $ageHours >= 24;
                                ?>
                                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.35rem;" class="<?= $currentRole === 'qc' ? 'qc-badges' : '' ?>">
                                    <span class="badge" style="<?= $statusStyle ?> text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em; padding: 0.2rem 0.5rem; border-radius: 6px;">
                                        <?php if ($survey['status'] === 'Pending') : ?>
                                            <span style="display: inline-block; width: 6px; height: 6px; background: #fbbf24; border-radius: 50%; margin-right: 0.25rem; animation: pulse 1.5s infinite;"></span>
                                        <?php endif; ?>
                                        <?= esc($survey['status']) ?>
                                    </span>
                                    <?php if ($isAging) : ?>
                                        <span class="badge" style="background: rgba(245, 158, 11, 0.08); color: #f59e0b; border: 1px dashed rgba(245, 158, 11, 0.35); text-transform: uppercase; font-size: 0.6rem; letter-spacing: 0.06em; padding: 0.12rem 0.4rem; border-radius: 6px;">
                                            Aging 24h+
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <h3 class="card-title <?= $currentRole === 'qc' ? 'qc-card-title' : '' ?>" style="font-size: <?= $currentRole === 'qc' ? '1.05rem' : '1.2rem' ?>; line-height: 1.4; margin-bottom: <?= $currentRole === 'qc' ? '0.6rem' : '0.75rem' ?>; font-weight: 600;" title="<?= esc($survey['project_name']) ?>">
                                <?php if (!empty($survey['project_id_code'])) : ?>
                                    <span style="color: var(--text-secondary); font-size: <?= $currentRole === 'qc' ? '0.85rem' : '0.95rem' ?>; font-weight: 500;">[<?= esc($survey['project_id_code']) ?>]</span>
                                <?php endif; ?>
                                <?= esc($survey['project_name']) ?>
                            </h3>

                            <div class="<?= $currentRole === 'qc' ? 'qc-badges' : '' ?>" style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: <?= $currentRole === 'qc' ? '0.85rem' : '1rem' ?>;">
                                <?php
                                $typeLabel = 'Lapangan';
                                $typeStyle = 'background: rgba(37, 99, 235, 0.08); color: #3b82f6; border: 1px solid rgba(37, 99, 235, 0.2);';
                                if (isset($survey['type'])) {
                                    if ($survey['type'] === 'pancang') {
                                        $typeLabel = 'Pancang';
                                        $typeStyle = 'background: rgba(139, 92, 246, 0.08); color: #a855f7; border: 1px solid rgba(139, 92, 246, 0.2);';
                                    } elseif ($survey['type'] === 'leica') {
                                        $typeLabel = 'Leica';
                                        $typeStyle = 'background: rgba(14, 165, 233, 0.08); color: #0ea5e9; border: 1px solid rgba(14, 165, 233, 0.2);';
                                    }
                                }
                                ?>
                                <span class="badge" style="font-size: 0.75rem; <?= $typeStyle ?>">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    <?= $typeLabel ?>
                                </span>

                                <span class="badge badge-info" style="font-size: 0.75rem; background: rgba(255,255,255,0.03); color: var(--text-secondary); border: 1px solid var(--border-color);">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                        <circle cx="12" cy="13" r="4"></circle>
                                    </svg>
                                    <?= $survey['image_count'] ?> <?= (isset($survey['type']) && $survey['type'] !== 'lapangan') ? 'Berkas' : 'Gambar' ?>
                                </span>

                                <?php if ($currentRole === 'qc') : ?>
                                    <span class="badge" style="font-size: 0.75rem; background: rgba(168, 85, 247, 0.08); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.15);">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        Surveyor: <?= !empty($survey['surveyor_name']) ? esc($survey['surveyor_name']) : 'Anonim' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; margin-top: 1rem; display: flex; justify-content: space-between; align-items: center; position: relative;">
                            <!-- Aksi Dropdown (Edit, ZIP, Hapus) -->
                            <div>
                                <?php if ($currentRole === 'surveyor' || $currentRole === 'qc') : ?>
                                    <div class="dropdown-actions" style="position: relative; display: inline-block;">
                                        <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" style="padding: 0.4rem 0.75rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.25rem; font-weight: 600;" onclick="toggleCardDropdown(event, <?= $survey['id'] ?>)">
                                            <span>Aksi</span>
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 2px;">
                                                <polyline points="6 9 12 15 18 9"></polyline>
                                            </svg>
                                        </button>

                                        <div id="dropdown-menu-<?= $survey['id'] ?>" class="dropdown-menu-custom" style="display: none; position: absolute; bottom: calc(100% + 8px); left: 0; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); z-index: 100; min-width: 160px; padding: 0.4rem; flex-direction: column; gap: 0.2rem;">
                                            <?php if ($currentRole === 'qc') : ?>
                                                <a href="<?= base_url('survey/download-zip/' . $survey['id']) ?>" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.75rem; border-radius: 6px; color: #a855f7; text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: var(--transition);" onmouseover="this.style.background='rgba(168, 85, 247, 0.06)'" onmouseout="this.style.background='none'">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                        <polyline points="7 10 12 15 17 10"></polyline>
                                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                                    </svg>
                                                    <span>Unduh ZIP</span>
                                                </a>
                                            <?php endif; ?>

                                            <a href="<?= base_url('survey/edit/' . $survey['id']) ?>" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.75rem; border-radius: 6px; color: #3b82f6; text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: var(--transition);" onmouseover="this.style.background='rgba(59, 130, 246, 0.06)'" onmouseout="this.style.background='none'">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                                <span>Edit Data</span>
                                            </a>

                                            <div style="border-top: 1px solid var(--border-color); margin: 0.25rem 0;"></div>

                                            <form action="<?= base_url('survey/delete/' . $survey['id']) ?>" method="post" onsubmit="confirmDelete(event, this);" style="display: block; margin: 0;">
                                                <?= csrf_field() ?>
                                                <button type="submit" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.75rem; border-radius: 6px; color: #ef4444; background: none; border: none; text-align: left; width: 100%; font-family: var(--font-sans); font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: var(--transition);" onmouseover="this.style.background='rgba(239, 68, 68, 0.06)'" onmouseout="this.style.background='none'">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    </svg>
                                                    <span>Hapus Data</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Aksi Utama: Detail -->
                            <div>
                                <a href="<?= base_url('survey/' . $survey['id']) ?>" class="btn btn-primary btn-sm" style="padding: 0.4rem 0.75rem; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;">
                                    <span>Detail</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (isset($pager)) : ?>
                <div class="<?= $currentRole === 'qc' ? 'qc-survey-pager' : '' ?>">
                    <?= $pager->links('surveys', 'default_simple') ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- RIGHT COLUMN: Timeline Log Aktivitas (QC ONLY) -->
    <?php if ($currentRole === 'qc') : ?>
        <div class="card" style="padding: 1.25rem 1.5rem; display: flex; flex-direction: column; max-height: 520px; overflow: visible;">
            <h4 style="font-size: 1rem; font-weight: 700; margin-bottom: 1.25rem; border-left: 4px solid var(--accent-primary); padding-left: 0.75rem; display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                Audit Trail (Terbaru)
            </h4>

            <div class="scrollable-timeline" style="overflow-y: auto; flex-grow: 1; padding-right: 0.5rem; display: flex; flex-direction: column; gap: 1rem; position: relative; padding-left: 1.25rem; border-left: 2px solid var(--border-color);">
                <?php if (empty($activityLogs)) : ?>
                    <p style="color: var(--text-secondary); font-size: 0.85rem; text-align: center; padding: 2rem 0;">Belum ada log aktivitas yang tercatat.</p>
                <?php else : ?>
                    <?php foreach ($activityLogs as $log) : ?>
                        <?php
                        $badgeStyle = 'background: rgba(37,99,235,0.06); color: var(--accent-primary); border: 1px solid rgba(37,99,235,0.15);';
                        if ($log['action'] === 'login') {
                            $badgeStyle = 'background: rgba(22,163,74,0.06); color: #16a34a; border: 1px solid rgba(22,163,74,0.15);';
                        } elseif ($log['action'] === 'logout' || $log['action'] === 'delete') {
                            $badgeStyle = 'background: rgba(220,38,38,0.06); color: #dc2626; border: 1px solid rgba(220,38,38,0.15);';
                        } elseif ($log['action'] === 'approved') {
                            $badgeStyle = 'background: rgba(22,163,74,0.1); color: #16a34a; border: 1px solid rgba(22,163,74,0.25);';
                        } elseif ($log['action'] === 'rejected') {
                            $badgeStyle = 'background: rgba(220,38,38,0.1); color: #dc2626; border: 1px solid rgba(220,38,38,0.25);';
                        }
                        ?>
                        <div style="position: relative; display: flex; flex-direction: column; gap: 0.25rem;">
                            <!-- Titik Indikator Log -->
                            <span style="position: absolute; left: calc(-1.25rem - 6px); top: 6px; width: 10px; height: 10px; border-radius: 50%; background: var(--bg-card); border: 2px solid var(--accent-primary); box-shadow: 0 0 0 3px var(--bg-main);"></span>

                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; min-width: 0; flex: 1;">
                                    <strong style="font-size: 0.85rem; color: var(--text-primary); text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="<?= esc($log['user_fullname'] ?? 'Sistem') ?>"><?= esc($log['user_fullname'] ?? 'Sistem') ?></strong>
                                    <span class="badge" style="<?= $badgeStyle ?> text-transform: uppercase; font-size: 0.65rem; padding: 0.05rem 0.3rem; border-radius: 4px;"><?= esc($log['action']) ?></span>
                                </div>
                            </div>
                            <p style="font-size: 0.8rem; color: var(--text-secondary); line-height: 1.35;"><?= esc($log['description']) ?></p>
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.65rem; color: #94a3b8; margin-top: 0.1rem;">
                                <span><?= time_ago($log['created_at']) ?></span>
                                <span>IP: <?= esc($log['ip_address'] ?? 'N/A') ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if (isset($pager)) : ?>
                <?= $pager->links('logs', 'default_simple') ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ================= GRAFIK JS (QC ONLY) ================= -->
<?php if ($currentRole === 'qc' && !empty($stats)) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctxStatus = document.getElementById('chartStatusCanvas').getContext('2d');
            const statusData = <?= json_encode($chart_status) ?>;

            new window.Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(statusData),
                    datasets: [{
                        data: Object.values(statusData),
                        backgroundColor: [
                            '#10b981', // Approved -> Emerald
                            '#f59e0b', // Pending -> Amber
                            '#ef4444' // Rejected -> Red
                        ],
                        borderColor: '#1e293b',
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#94a3b8',
                                font: {
                                    family: 'Outfit',
                                    size: 11
                                },
                                padding: 12
                            }
                        }
                    },
                    cutout: '65%'
                }
            });

            const ctxSurveyors = document.getElementById('chartSurveyorsCanvas').getContext('2d');
            const surveyorData = <?= json_encode($chart_surveyors) ?>;

            new window.Chart(ctxSurveyors, {
                type: 'bar',
                data: {
                    labels: Object.keys(surveyorData),
                    datasets: [{
                        label: 'Jumlah Survei',
                        data: Object.values(surveyorData),
                        backgroundColor: 'rgba(168, 85, 247, 0.45)', // Purple accent
                        borderColor: '#a855f7',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(168, 85, 247, 0.65)'
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: {
                                    family: 'Outfit'
                                },
                                stepSize: 1
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#f8fafc',
                                font: {
                                    family: 'Outfit',
                                    weight: '600'
                                }
                            }
                        }
                    }
                }
            });

            const searchInput = document.getElementById('qc-surveyor-search');
            const tableBody = document.getElementById('qc-surveyor-table-body');
            if (searchInput && tableBody) {
                searchInput.addEventListener('input', function() {
                    const q = (this.value || '').toLowerCase().trim();
                    const rows = tableBody.querySelectorAll('tr[data-name]');
                    rows.forEach((tr) => {
                        const name = tr.getAttribute('data-name') || '';
                        tr.style.display = name.includes(q) ? '' : 'none';
                    });
                });
            }
        });
    </script>
<?php endif; ?>

<?php if ($currentRole === 'surveyor') : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartCanvas = document.getElementById('chartSurveyorTypesCanvas');
            if (!chartCanvas || !window.Chart) return;

            const typeData = <?= json_encode($chart_surveyor_types) ?>;
            const ctx = chartCanvas.getContext('2d');

            new window.Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(typeData),
                    datasets: [{
                        data: Object.values(typeData),
                        backgroundColor: [
                            'rgba(14, 165, 233, 0.55)',
                            'rgba(20, 184, 166, 0.55)',
                            'rgba(139, 92, 246, 0.55)',
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#64748b',
                                font: {
                                    family: 'Outfit',
                                    size: 10,
                                    weight: '600'
                                },
                                padding: 8,
                                boxWidth: 10
                            }
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                    cutout: '62%'
                }
            });
        });
    </script>
<?php endif; ?>

<script>
    function toggleCardDropdown(event, surveyId) {
        event.stopPropagation();

        // Cari semua dropdown menu custom
        const dropdowns = document.querySelectorAll('.dropdown-menu-custom');
        dropdowns.forEach(menu => {
            if (menu.id !== 'dropdown-menu-' + surveyId) {
                menu.style.display = 'none';
            }
        });

        const menu = document.getElementById('dropdown-menu-' + surveyId);
        if (menu.style.display === 'none' || menu.style.display === '') {
            menu.style.display = 'flex';
        } else {
            menu.style.display = 'none';
        }
    }

    // Tutup dropdown jika klik di tempat lain
    document.addEventListener('click', function(event) {
        const dropdowns = document.querySelectorAll('.dropdown-menu-custom');
        dropdowns.forEach(menu => {
            menu.style.display = 'none';
        });
    });
</script>

<style>
    .scrollable-timeline::-webkit-scrollbar {
        width: 6px;
    }

    .scrollable-timeline::-webkit-scrollbar-track {
        background: transparent;
    }

    .scrollable-timeline::-webkit-scrollbar-thumb {
        background: rgba(156, 163, 175, 0.3);
        border-radius: 10px;
    }

    .scrollable-timeline::-webkit-scrollbar-thumb:hover {
        background: rgba(156, 163, 175, 0.5);
    }

    @media (max-width: 992px) {
        .dashboard-lower-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?= $this->endSection() ?>