<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Daftar Pemilik Gambar</h1>
        <p class="page-subtitle">Daftar orang lapangan/pemilik yang berkontribusi mengupload gambar survei</p>
    </div>
</div>

<?php if (empty($owners)) : ?>
    <div class="empty-state">
        <div class="empty-icon">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
        </div>
        <h3 class="card-title">Belum Ada Pemilik Terdaftar</h3>
        <p class="empty-text">Daftar pemilik akan terisi secara otomatis ketika Anda mengunggah gambar survei baru.</p>
    </div>
<?php else : ?>
    <div class="grid">
        <?php foreach ($owners as $owner) : ?>
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 180px;">
                <div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <div style="background: rgba(168, 85, 247, 0.1); color: var(--accent-secondary); padding: 0.75rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <h3 class="card-title" style="margin-bottom: 0;"><?= esc($owner['name']) ?></h3>
                    </div>
                    
                    <span class="badge badge-info">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="9" y1="3" x2="9" y2="21"></line>
                        </svg>
                        Memiliki <?= $owner['image_count'] ?> Gambar Survei
                    </span>
                </div>

                <div class="card-actions" style="margin-top: 1.5rem;">
                    <a href="<?= base_url('owner/' . $owner['id']) ?>" class="btn btn-secondary btn-sm" style="width: 100%;">
                        <span>Lihat Semua Gambar</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
