<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
            <span class="badge badge-info" style="font-size: 0.8rem; font-weight: 700; background: rgba(99, 102, 241, 0.12); color: var(--accent-primary);">
                Project ID: <?= esc($project['project_id']) ?>
            </span>
        </div>
        <h1 class="page-title" style="color: var(--text-primary);">
            <?= esc($project['project_name']) ?>
        </h1>
        <p class="page-subtitle">Daftar semua kontribusi data survei yang diunggah di bawah proyek ini</p>
    </div>
    
    <a href="<?= base_url('projects') ?>" class="btn btn-secondary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Kembali ke Daftar Proyek
    </a>
</div>

<!-- List Survei untuk Proyek Ini -->
<div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
    <h3 style="font-size: 1.35rem; font-weight: 600; border-left: 4px solid var(--accent-primary); padding-left: 0.75rem;">
        Data Survei Terkait
    </h3>
    <span style="font-size: 0.85rem; color: var(--text-secondary); background: rgba(255,255,255,0.03); border: 1px solid var(--border-color); padding: 0.25rem 0.75rem; border-radius: 20px;">
        Jumlah: <strong><?= count($surveys) ?></strong> Data
    </span>
</div>

<?php if (empty($surveys)) : ?>
    <div class="empty-state">
        <div class="empty-icon">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="9" y1="9" x2="15" y2="9"></line>
                <line x1="9" y1="13" x2="15" y2="13"></line>
            </svg>
        </div>
        <h3 class="card-title" style="margin-bottom: 0.5rem;">Tidak Ada Data Survei</h3>
        <p class="empty-text">Belum ada surveyor yang memasukkan data survei untuk Project ID ini.</p>
    </div>
<?php else : ?>
    <div class="grid">
        <?php foreach ($surveys as $survey) : ?>
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 200px; transition: var(--transition);">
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
                    
                    <h3 class="card-title" style="font-size: 1.15rem; line-height: 1.4; margin-bottom: 0.75rem; font-weight: 600;">
                        <?= esc($survey['project_name']) ?>
                    </h3>
                    
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem;">
                        <?php $isFieldSurvey = !isset($survey['type']) || $survey['type'] === 'lapangan'; ?>
                        <span class="badge badge-info" style="font-size: 0.75rem; background: rgba(255,255,255,0.03); color: var(--text-secondary); border: 1px solid var(--border-color);">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                <circle cx="12" cy="13" r="4"></circle>
                            </svg>
                            <?= $survey['image_count'] ?> <?= $isFieldSurvey ? 'Gambar' : 'Berkas' ?>
                        </span>
                        
                        <span class="badge" style="font-size: 0.75rem; background: rgba(168, 85, 247, 0.08); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.15);">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Surveyor: <?= !empty($survey['surveyor_name']) ? esc($survey['surveyor_name']) : 'Anonim' ?>
                        </span>
                    </div>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; margin-top: 1rem; display: flex; justify-content: space-between; align-items: center;">
                    <!-- Aksi Kiri: Unduh Berkas ZIP -->
                    <div>
                        <a href="<?= base_url('survey/download-zip/' . $survey['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 0.4rem 0.75rem; border-radius: 6px; border-color: rgba(168, 85, 247, 0.25); color: #c084fc; font-weight: 500; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            ZIP
                        </a>
                    </div>

                    <!-- Aksi Kanan: Detail -->
                    <div>
                        <a href="<?= base_url('survey/' . $survey['id']) ?>" class="btn btn-primary btn-sm" style="padding: 0.4rem 0.75rem; border-radius: 6px; font-weight: 500;">
                            <span>Detail Evaluasi</span>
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

<style>
@keyframes pulse {
    0% { transform: scale(0.95); opacity: 0.5; }
    50% { transform: scale(1.2); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.5; }
}
</style>

<?= $this->endSection() ?>
