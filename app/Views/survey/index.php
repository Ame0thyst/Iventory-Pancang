<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Load Chart.js from CDN for QC Dashboard Charts -->
<?php if ($currentRole === 'qc') : ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php endif; ?>

<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <h1 class="page-title" style="background: var(--accent-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <?= $currentRole === 'qc' ? 'Dashboard Pemantauan QC' : 'Dashboard Surveyor: ' . esc($currentSurveyor) ?>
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
                <p style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Total Gambar</p>
                <h3 style="font-size: 1.75rem; font-weight: 700; color: var(--accent-secondary); margin-top: 0.1rem;"><?= $stats['total_images'] ?></h3>
            </div>
        </div>
    </div>

    <!-- Visual Charts Panel -->
    <div class="grid" style="grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 3rem;">
        <!-- Chart 1: Donut Review Status -->
        <div class="card" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 320px; padding: 1.5rem;">
            <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1.25rem; align-self: flex-start; border-left: 3px solid var(--accent-primary); padding-left: 0.5rem;">Status Review Survei</h4>
            <div style="width: 100%; max-width: 220px; height: 220px;">
                <canvas id="chartStatusCanvas"></canvas>
            </div>
        </div>

        <!-- Chart 2: Bar Surveyor Contribution -->
        <div class="card" style="display: flex; flex-direction: column; min-height: 320px; padding: 1.5rem;">
            <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1.25rem; border-left: 3px solid var(--accent-secondary); padding-left: 0.5rem;">Kontribusi Survei per Surveyor</h4>
            <div style="flex: 1; width: 100%; position: relative;">
                <canvas id="chartSurveyorsCanvas"></canvas>
            </div>
        </div>
    </div>

    <!-- Audit Trail Timeline Widget (QC Only) -->
    <div class="card" style="margin-bottom: 3rem; padding: 1.5rem 2rem;">
        <h4 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.5rem; border-left: 4px solid var(--accent-primary); padding-left: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            Timeline Log Aktivitas Enterprise (Audit Trail)
        </h4>
        
        <?php if (empty($activityLogs)) : ?>
            <p style="color: var(--text-secondary); font-size: 0.9rem; text-align: center; padding: 2rem 0;">Belum ada log aktivitas yang tercatat.</p>
        <?php else : ?>
            <div style="display: flex; flex-direction: column; gap: 1rem; position: relative; padding-left: 1.5rem; border-left: 2px solid var(--border-color);">
                <?php foreach ($activityLogs as $log) : ?>
                    <?php 
                    // Tentukan warna icon dan badge log berdasarkan aksi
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
                        <span style="position: absolute; left: calc(-1.5rem - 6px); top: 6px; width: 10px; height: 10px; border-radius: 50%; background: var(--bg-card); border: 2px solid var(--accent-primary); box-shadow: 0 0 0 3px var(--bg-main);"></span>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <strong style="font-size: 0.9rem; color: var(--text-primary);"><?= esc($log['user_fullname'] ?? 'Sistem') ?></strong>
                                <span class="badge" style="<?= $badgeStyle ?> text-transform: uppercase; font-size: 0.65rem; padding: 0.1rem 0.4rem; border-radius: 5px;"><?= esc($log['action']) ?></span>
                            </div>
                            <span style="font-size: 0.75rem; color: var(--text-secondary);"><?= date('d M Y H:i:s', strtotime($log['created_at'])) ?></span>
                        </div>
                        <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.4;"><?= esc($log['description']) ?></p>
                        <div style="font-size: 0.7rem; color: #94a3b8; display: flex; align-items: center; gap: 0.25rem; margin-top: 0.1rem;">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                            <span>IP Pengguna: <?= esc($log['ip_address'] ?? 'N/A') ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pulsing keyframes for pending marker -->
    <style>
    @keyframes pulse {
        0% { transform: scale(0.95); opacity: 0.5; }
        50% { transform: scale(1.2); opacity: 1; }
        100% { transform: scale(0.95); opacity: 0.5; }
    }
    </style>
<?php endif; ?>

<!-- ================= SARI BERKAS PROJECT ID (QC ONLY) ================= -->
<?php if ($currentRole === 'qc' && !empty($projectsList)) : ?>
    <form action="<?= base_url('/') ?>" method="get" style="display: flex; gap: 1rem; align-items: center; background: var(--bg-card); border: 1px solid var(--border-color); padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 2rem;">
        <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary); display: flex; align-items: center; gap: 0.35rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
            </svg>
            Saring Proyek:
        </div>
        <div style="flex: 1; max-width: 320px;">
            <select name="project_id" class="form-control" onchange="this.form.submit()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px;">
                <option value="">-- Tampilkan Semua Proyek --</option>
                <?php foreach ($projectsList as $proj) : ?>
                    <option value="<?= $proj['id'] ?>" <?= (isset($_GET['project_id']) && $_GET['project_id'] == $proj['id']) ? 'selected' : '' ?>>
                        <?= esc($proj['project_id']) ?> - <?= esc($proj['project_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if (!empty($_GET['project_id'])) : ?>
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
        Ditemukan: <strong><?= count($surveys) ?></strong> Data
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
    <div class="grid">
        <?php foreach ($surveys as $survey) : ?>
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 220px; transition: var(--transition);">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
                        <div class="card-meta" style="margin-bottom: 0;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span><?= date('d M Y', strtotime($survey['survey_date'])) ?></span>
                        </div>
                        
                        <!-- Review Status Badge -->
                        <?php 
                        $statusClass = 'badge-info';
                        $statusStyle = 'background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);';
                        if ($survey['status'] === 'Approved') {
                            $statusStyle = 'background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);';
                        } elseif ($survey['status'] === 'Rejected') {
                            $statusStyle = 'background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3);';
                        }
                        ?>
                        <span class="badge" style="<?= $statusStyle ?> text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em; padding: 0.2rem 0.5rem; border-radius: 6px;">
                            <?php if ($survey['status'] === 'Pending') : ?>
                                <span style="display: inline-block; width: 6px; height: 6px; background: #fbbf24; border-radius: 50%; margin-right: 0.25rem; animation: pulse 1.5s infinite;"></span>
                            <?php endif; ?>
                            <?= esc($survey['status']) ?>
                        </span>
                    </div>
                    
                    <h3 class="card-title" style="font-size: 1.2rem; line-height: 1.4; margin-bottom: 0.75rem; font-weight: 600;" title="<?= esc($survey['project_name']) ?>">
                        <?php if (!empty($survey['project_id_code'])) : ?>
                            <span style="color: var(--text-secondary); font-size: 0.95rem; font-weight: 500;">[<?= esc($survey['project_id_code']) ?>]</span> 
                        <?php endif; ?>
                        <?= esc($survey['project_name']) ?>
                    </h3>
                    
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem;">
                        <span class="badge badge-info" style="font-size: 0.75rem; background: rgba(255,255,255,0.03); color: var(--text-secondary); border: 1px solid var(--border-color);">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                <circle cx="12" cy="13" r="4"></circle>
                            </svg>
                            <?= $survey['image_count'] ?> Gambar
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

                <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; margin-top: 1rem; display: flex; justify-content: space-between; align-items: center;">
                    <!-- Aksi Kiri: Hapus jika Surveyor, Unduh ZIP jika QC -->
                    <div>
                        <?php if ($currentRole === 'surveyor') : ?>
                            <form action="<?= base_url('survey/delete/' . $survey['id']) ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek survei ini beserta semua gambarnya secara permanen?');" style="display: inline;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.4rem 0.75rem; border-radius: 6px; font-weight: 500;" title="Hapus Survei">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($currentRole === 'qc') : ?>
                            <a href="<?= base_url('survey/download-zip/' . $survey['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 0.4rem 0.75rem; border-radius: 6px; border-color: rgba(168, 85, 247, 0.25); color: #c084fc; font-weight: 500; display: inline-flex; align-items: center; gap: 0.25rem;" title="Unduh Berkas ZIP">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Unduh ZIP
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Aksi Kanan: Detail & Edit -->
                    <div style="display: flex; gap: 0.5rem;">
                        <?php if ($currentRole === 'surveyor') : ?>
                            <a href="<?= base_url('survey/edit/' . $survey['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 0.4rem 0.75rem; border-radius: 6px; border-color: rgba(99, 102, 241, 0.25); color: #818cf8; font-weight: 500;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                                Edit
                            </a>
                        <?php endif; ?>
                        
                        <a href="<?= base_url('survey/' . $survey['id']) ?>" class="btn btn-primary btn-sm" style="padding: 0.4rem 0.75rem; border-radius: 6px; font-weight: 500;">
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
<?php endif; ?>

<!-- ================= CHARTS CODE JS (QC ONLY) ================= -->
<?php if ($currentRole === 'qc' && !empty($stats)) : ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Chart Status Review (Donut)
    const ctxStatus = document.getElementById('chartStatusCanvas').getContext('2d');
    const statusData = <?= json_encode($chart_status) ?>;
    
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: [
                    '#10b981', // Approved -> Emerald
                    '#f59e0b', // Pending -> Amber
                    '#ef4444'  // Rejected -> Red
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

    // 2. Chart Surveyor Contributions (Horizontal Bar)
    const ctxSurveyors = document.getElementById('chartSurveyorsCanvas').getContext('2d');
    const surveyorData = <?= json_encode($chart_surveyors) ?>;
    
    new Chart(ctxSurveyors, {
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
});
</script>
<?php endif; ?>

<?= $this->endSection() ?>
