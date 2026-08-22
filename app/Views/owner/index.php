<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$cRole = session()->get('current_role') ?? 'surveyor';
?>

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

                <div class="card-actions" style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                    <a href="<?= base_url('owner/' . $owner['id']) ?>" class="btn btn-secondary btn-sm" style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem;">
                        <span>Lihat Semua Gambar</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>

                    <?php if ($cRole === 'qc' || $cRole === 'supervisor') : ?>
                        <?php 
                        $isSystemOwner = in_array($owner['name'], ['Data Pancang', 'Data Leica', 'Umum/Anonim'], true);
                        ?>
                        <div style="display: flex; gap: 0.5rem; width: 100%;">
                            <?php if ($isSystemOwner) : ?>
                                <button type="button" class="btn btn-secondary btn-sm" style="flex: 1; opacity: 0.5; cursor: not-allowed; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem;" disabled title="System Reserved (Tidak dapat diubah)">
                                    <span>System</span>
                                </button>
                            <?php else : ?>
                                <button type="button" class="btn btn-secondary btn-sm" style="flex: 1; border-color: rgba(99, 102, 241, 0.3); color: #818cf8; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem;" onclick="editOwner(<?= $owner['id'] ?>, '<?= esc($owner['name']) ?>')" title="Edit Nama Pemilik">
                                    Edit
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                
                                <form action="<?= base_url('owners/delete/' . $owner['id']) ?>" method="post" onsubmit="confirmDelete(event, this);" style="flex: 1; display: inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm" style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem;" title="Hapus Pemilik">
                                        Hapus
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($cRole === 'qc' || $cRole === 'supervisor') : ?>
<script>
function editOwner(id, currentName) {
    Swal.fire({
        title: 'Edit Nama Pemilik Gambar',
        html: `
            <div style="text-align: left;">
                <label style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.35rem; display: block; color: var(--text-primary);">Nama Pemilik *</label>
                <input id="swal-owner-name" class="swal2-input" placeholder="Contoh: Pak Budi" value="${currentName}" style="margin: 0; width: 100%; box-sizing: border-box; font-size: 0.9rem; height: 42px; border-radius: 8px;">
            </div>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan Perubahan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#64748b',
        preConfirm: () => {
            const newName = document.getElementById('swal-owner-name').value.trim();
            if (!newName) {
                Swal.showValidationMessage('Nama pemilik wajib diisi!');
                return false;
            }
            return { name: newName };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `<?= base_url('owners/update/') ?>${id}`;
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.name = 'name';
            nameInput.value = result.value.name;
            form.appendChild(nameInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
<?php endif; ?>

<?= $this->endSection() ?>
