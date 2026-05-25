<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <span class="badge badge-info" style="margin-bottom: 0.5rem; background: rgba(168, 85, 247, 0.1); color: var(--accent-secondary);">Detail Pemilik Gambar</span>
        <h1 class="page-title">Galeri: <?= esc($owner['name']) ?></h1>
        <p class="page-subtitle">Menampilkan seluruh gambar survei yang dikelompokkan atas nama pemilik ini</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="<?= base_url('owners') ?>" class="btn btn-secondary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Daftar
        </a>
    </div>
</div>

<?php if (empty($images)) : ?>
    <div class="empty-state">
        <div class="empty-icon">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <h3 class="card-title">Tidak Ada Gambar</h3>
        <p class="empty-text">Pemilik ini belum memiliki gambar survei yang diunggah.</p>
    </div>
<?php else : ?>
    <div class="gallery-grid">
        <?php foreach ($images as $img) : ?>
            <div class="gallery-item">
                <div class="gallery-img-wrapper" style="cursor: pointer;" onclick="openImageModal('<?= base_url($img['image_path']) ?>', '<?= esc($img['image_name']) ?>')">
                    <img src="<?= base_url($img['image_path']) ?>" alt="<?= esc($img['image_name']) ?>" class="gallery-img" loading="lazy">
                </div>
                <div class="gallery-info">
                    <h4 class="gallery-label" title="<?= esc($img['image_name']) ?>"><?= esc($img['image_name']) ?></h4>
                    <p class="gallery-sub" style="margin-bottom: 0.5rem;">Diunggah: <?= date('d/m/Y H:i', strtotime($img['created_at'])) ?></p>
                    <div style="border-top: 1px solid var(--border-color); padding-top: 0.5rem; margin-top: 0.5rem;">
                        <span style="font-size: 0.75rem; color: var(--text-secondary); display: block;">Proyek:</span>
                        <a href="<?= base_url('survey/' . $img['survey_id']) ?>" style="color: var(--accent-primary); font-size: 0.85rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <?= esc($img['project_name']) ?>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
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

<!-- HTML Lightbox / Image Modal -->
<div id="image-lightbox" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(8px); z-index: 999; justify-content: center; align-items: center; padding: 2rem;">
    <div style="position: absolute; top: 1.5rem; right: 1.5rem; cursor: pointer; color: white;" onclick="closeImageModal()">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </div>
    <div style="max-width: 90%; max-height: 85%; display: flex; flex-direction: column; align-items: center; justify-content: center;">
        <img id="lightbox-img" src="" alt="" style="max-width: 100%; max-height: 75vh; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 20px 50px rgba(0,0,0,0.5); object-fit: contain;">
        <h3 id="lightbox-title" style="color: white; margin-top: 1.5rem; font-weight: 600; font-size: 1.25rem;"></h3>
    </div>
</div>

<script>
function openImageModal(src, title) {
    const modal = document.getElementById('image-lightbox');
    const img = document.getElementById('lightbox-img');
    const titleEl = document.getElementById('lightbox-title');
    
    img.src = src;
    titleEl.textContent = title;
    
    modal.style.display = 'flex';
    modal.style.opacity = '0';
    setTimeout(() => {
        modal.style.transition = 'opacity 0.3s ease';
        modal.style.opacity = '1';
    }, 10);
}

function closeImageModal() {
    const modal = document.getElementById('image-lightbox');
    modal.style.opacity = '0';
    setTimeout(() => {
        modal.style.display = 'none';
    }, 300);
}

// Close on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});

// Close when clicking background
document.getElementById('image-lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});
</script>

<?= $this->endSection() ?>
