<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    .container {
        max-width: 1600px !important;
        width: 100%;
    }

    .overview-detail-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .section-divider {
        border-top: 1.5px solid var(--border-color);
        margin: 3rem 0;
    }

    .module-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid var(--border-color);
        padding-bottom: 0.75rem;
    }

    .module-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .survey-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.25rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.01);
    }

    .survey-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.03);
        border-color: rgba(99, 102, 241, 0.25);
    }

    .survey-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.25rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .file-chip {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        background: rgba(248, 250, 252, 0.8);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        font-size: 0.875rem;
        transition: all 0.25s ease;
    }

    .file-chip:hover {
        background: #ffffff;
        border-color: rgba(99, 102, 241, 0.3);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
    }

    .file-badge {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 0.15rem 0.35rem;
        border-radius: 4px;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .files-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1rem;
    }

    .badge-status {
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        font-weight: 700;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="overview-detail-card">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1.5rem;">
        <div>
            <a href="<?= base_url('overview') ?>" class="btn btn-secondary btn-sm" style="margin-bottom: 1rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali ke Rekap
            </a>
            <h1 class="page-title" style="color: var(--text-primary);">
                <span style="color: var(--text-secondary); font-weight: 500;">[<?= esc($project['project_id']) ?>]</span> 
                <?= esc($project['project_name']) ?>
            </h1>
            <p class="page-subtitle">Kumpulan berkas hasil survey lapangan, data pancang, dan data leica dalam satu ID proyek</p>
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <a href="<?= base_url('overview/download-all/' . $project['id']) ?>" class="btn btn-primary" style="background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%); border: none; padding: 0.65rem 1.5rem; box-shadow: 0 4px 15px rgba(37,99,235,0.3); display: inline-flex; align-items: center; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                Unduh Semua Data (ZIP)
            </a>
        </div>
    </div>

    <!-- ================= SECTION 1: SURVEY LAPANGAN ================= -->
    <div>
        <div class="module-header">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #3b82f6;">
                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                <polyline points="2 17 12 22 22 17"></polyline>
                <polyline points="2 12 12 17 22 12"></polyline>
            </svg>
            <h2 class="module-title">1. Data Survey Lapangan (Lahan)</h2>
            <span class="badge badge-info" style="background: rgba(37,99,235,0.08); color: #3b82f6;"><?= count($lapanganSurveys) ?> Data</span>
        </div>

        <?php if (empty($lapanganSurveys)) : ?>
            <p style="color: var(--text-secondary); font-style: italic; margin-left: 0.5rem; margin-bottom: 2rem;">Belum ada laporan data survey lapangan untuk proyek ini.</p>
        <?php else : ?>
            <?php foreach ($lapanganSurveys as $srv) : ?>
                <div class="survey-card">
                    <div class="survey-header-row">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <strong style="font-size: 1rem; color: var(--text-primary);"><?= date('d F Y', strtotime($srv['survey_date'])) ?></strong>
                                <?php 
                                $statusStyle = 'background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);';
                                if ($srv['status'] === 'Approved') {
                                    $statusStyle = 'background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);';
                                } elseif ($srv['status'] === 'Rejected') {
                                    $statusStyle = 'background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3);';
                                }
                                ?>
                                <span class="badge-status" style="<?= $statusStyle ?>"><?= esc($srv['status']) ?></span>
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                Surveyor: <strong><?= esc($srv['surveyor_name']) ?></strong> &bull; Diunggah: <?= date('d/m/Y H:i', strtotime($srv['created_at'])) ?>
                            </div>
                        </div>
                        <a href="<?= base_url('survey/' . $srv['id']) ?>" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 0.4rem 0.75rem;">Periksa Detail & QC</a>
                    </div>

                    <!-- Files Grid -->
                    <div class="files-grid">
                        <?php foreach ($srv['files'] as $f) : ?>
                            <?php 
                            $ext = strtolower(pathinfo($f['image_path'], PATHINFO_EXTENSION));
                            ?>
                            <div class="file-chip" onclick="window.open('<?= base_url($f['image_path']) ?>', '_blank')" style="cursor: pointer;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; min-width: 0; flex: 1;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #3b82f6; flex-shrink: 0;"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                                    <span style="text-overflow: ellipsis; overflow: hidden; white-space: nowrap; font-weight: 600; font-size: 0.825rem;" title="<?= esc($f['image_name']) ?>"><?= esc($f['image_name']) ?></span>
                                </div>
                                <span class="file-badge" style="background: rgba(37,99,235,0.06); color: #3b82f6; border-color: rgba(37,99,235,0.15);"><?= $ext ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="section-divider"></div>

    <!-- ================= SECTION 2: DATA PANCANG ================= -->
    <div>
        <div class="module-header">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #8b5cf6;">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="9" y1="3" x2="9" y2="21"></line>
                <line x1="15" y1="3" x2="15" y2="21"></line>
            </svg>
            <h2 class="module-title">2. Data Pemancangan (Pancang)</h2>
            <span class="badge badge-info" style="background: rgba(139,92,246,0.08); color: #8b5cf6;"><?= count($pancangSurveys) ?> Data</span>
        </div>

        <?php if (empty($pancangSurveys)) : ?>
            <p style="color: var(--text-secondary); font-style: italic; margin-left: 0.5rem; margin-bottom: 2rem;">Belum ada berkas data pemancangan untuk proyek ini.</p>
        <?php else : ?>
            <?php foreach ($pancangSurveys as $srv) : ?>
                <div class="survey-card">
                    <div class="survey-header-row">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <strong style="font-size: 1rem; color: var(--text-primary);"><?= date('d F Y', strtotime($srv['survey_date'])) ?></strong>
                                <?php 
                                $statusStyle = 'background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);';
                                if ($srv['status'] === 'Approved') {
                                    $statusStyle = 'background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);';
                                } elseif ($srv['status'] === 'Rejected') {
                                    $statusStyle = 'background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3);';
                                }
                                ?>
                                <span class="badge-status" style="<?= $statusStyle ?>"><?= esc($srv['status']) ?></span>
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                Surveyor: <strong><?= esc($srv['surveyor_name']) ?></strong> &bull; Diunggah: <?= date('d/m/Y H:i', strtotime($srv['created_at'])) ?>
                            </div>
                        </div>
                        <a href="<?= base_url('survey/' . $srv['id']) ?>" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 0.4rem 0.75rem;">Periksa Detail & QC</a>
                    </div>

                    <!-- Files Grid -->
                    <div class="files-grid">
                        <?php foreach ($srv['files'] as $f) : ?>
                            <?php 
                            $ext = strtolower(pathinfo($f['image_path'], PATHINFO_EXTENSION));
                            $badgeColor = '#64748b';
                            $badgeBg = 'rgba(100, 116, 139, 0.05)';
                            if ($ext === 'pdf') {
                                $badgeColor = '#ef4444';
                                $badgeBg = 'rgba(239, 68, 68, 0.06)';
                            } elseif (in_array($ext, ['zip', 'rar'])) {
                                $badgeColor = '#f59e0b';
                                $badgeBg = 'rgba(245, 158, 11, 0.06)';
                            }
                            ?>
                            <div class="file-chip" onclick="window.open('<?= base_url($f['image_path']) ?>', '_blank')" style="cursor: pointer;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; min-width: 0; flex: 1;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #8b5cf6; flex-shrink: 0;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                    <span style="text-overflow: ellipsis; overflow: hidden; white-space: nowrap; font-weight: 600; font-size: 0.825rem;" title="<?= esc($f['image_name']) ?>"><?= esc($f['image_name']) ?></span>
                                </div>
                                <span class="file-badge" style="background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; border-color: rgba(0,0,0,0.06);"><?= $ext ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="section-divider"></div>

    <!-- ================= SECTION 3: DATA LEICA ================= -->
    <div>
        <div class="module-header">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #0ea5e9;">
                <circle cx="12" cy="12" r="10"></circle>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <h2 class="module-title">3. Data Laser Scanning (Leica)</h2>
            <span class="badge badge-info" style="background: rgba(14,165,233,0.08); color: #0ea5e9;"><?= count($leicaSurveys) ?> Data</span>
        </div>

        <?php if (empty($leicaSurveys)) : ?>
            <p style="color: var(--text-secondary); font-style: italic; margin-left: 0.5rem; margin-bottom: 2rem;">Belum ada berkas data Leica untuk proyek ini.</p>
        <?php else : ?>
            <?php foreach ($leicaSurveys as $srv) : ?>
                <div class="survey-card">
                    <div class="survey-header-row">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <strong style="font-size: 1rem; color: var(--text-primary);"><?= date('d F Y', strtotime($srv['survey_date'])) ?></strong>
                                <?php 
                                $statusStyle = 'background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);';
                                if ($srv['status'] === 'Approved') {
                                    $statusStyle = 'background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);';
                                } elseif ($srv['status'] === 'Rejected') {
                                    $statusStyle = 'background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3);';
                                }
                                ?>
                                <span class="badge-status" style="<?= $statusStyle ?>"><?= esc($srv['status']) ?></span>
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                Surveyor: <strong><?= esc($srv['surveyor_name']) ?></strong> &bull; Diunggah: <?= date('d/m/Y H:i', strtotime($srv['created_at'])) ?>
                            </div>
                        </div>
                        <a href="<?= base_url('survey/' . $srv['id']) ?>" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 0.4rem 0.75rem;">Periksa Detail & QC</a>
                    </div>

                    <!-- Files Grid -->
                    <div class="files-grid">
                        <?php foreach ($srv['files'] as $f) : ?>
                            <?php 
                            $ext = strtolower(pathinfo($f['image_path'], PATHINFO_EXTENSION));
                            $badgeColor = '#64748b';
                            $badgeBg = 'rgba(100, 116, 139, 0.05)';
                            if ($ext === 'pdf') {
                                $badgeColor = '#ef4444';
                                $badgeBg = 'rgba(239, 68, 68, 0.06)';
                            } elseif (in_array($ext, ['csv', 'gsi', 'txt'])) {
                                $badgeColor = '#10b981';
                                $badgeBg = 'rgba(16, 185, 129, 0.06)';
                            }
                            ?>
                            <div class="file-chip" onclick="window.open('<?= base_url($f['image_path']) ?>', '_blank')" style="cursor: pointer;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; min-width: 0; flex: 1;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #0ea5e9; flex-shrink: 0;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                    <span style="text-overflow: ellipsis; overflow: hidden; white-space: nowrap; font-weight: 600; font-size: 0.825rem;" title="<?= esc($f['image_name']) ?>"><?= esc($f['image_name']) ?></span>
                                </div>
                                <span class="file-badge" style="background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; border-color: rgba(0,0,0,0.06);"><?= $ext ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
