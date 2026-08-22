<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <h1 class="page-title" style="background: var(--accent-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            Manajemen & Pelacakan Proyek
        </h1>
        <p class="page-subtitle">Kelola kode Project ID dan lacak kontribusi survei dalam rentang waktu tertentu</p>
    </div>
</div>

<!-- Grid Utama: Form Tambah Proyek & Daftar Proyek -->
<div class="grid" style="grid-template-columns: 1fr 2fr; gap: 2rem; margin-bottom: 3rem; align-items: start;">
    
    <!-- Kolom Kiri: Form Tambah Proyek Baru -->
    <div class="card" style="background: var(--bg-card); position: sticky; top: 90px;">
        <h3 class="card-title" style="border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-primary);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Proyek Baru
        </h3>

        <!-- Tampilkan Error Validasi khusus form proyek -->
        <?php if (session()->getFlashdata('errors')) : ?>
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); padding: 0.75rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <ul style="margin: 0; padding-left: 1.25rem; color: var(--danger); font-size: 0.85rem; font-weight: 500;">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('projects/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="project_id" class="form-label">Project ID / Kode *</label>
                <input type="text" name="project_id" id="project_id" class="form-control" placeholder="Contoh: PRJ-2026-001" value="<?= old('project_id') ?>" required style="text-transform: uppercase;">
                <p style="color: var(--text-secondary); font-size: 0.75rem; margin-top: 0.25rem;">Kode unik identifikasi proyek.</p>
            </div>

            <div class="form-group">
                <label for="project_name" class="form-label">Nama Proyek *</label>
                <input type="text" name="project_name" id="project_name" class="form-control" placeholder="Contoh: Pembangunan Jembatan Cisadane" value="<?= old('project_name') ?>" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
                Simpan Project ID
            </button>
        </form>
    </div>

    <!-- Kolom Kanan: Daftar Proyek Aktif -->
    <div class="card" style="background: var(--bg-card); min-height: 400px; display: flex; flex-direction: column;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem; margin-bottom: 1.5rem;">
            <h3 class="card-title" style="margin-bottom: 0; display: flex; align-items: center; gap: 0.5rem; color: var(--text-primary);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-secondary);">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                </svg>
                Daftar Proyek Aktif
            </h3>
            <span style="font-size: 0.8rem; font-weight: 600; background: rgba(99, 102, 241, 0.1); color: var(--accent-primary); padding: 0.25rem 0.6rem; border-radius: 20px;">
                Total: <?= count($projects) ?> Proyek
            </span>
        </div>

        <?php if (empty($projects)) : ?>
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 3rem 1rem;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-secondary); margin-bottom: 1rem;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <h4 style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.25rem;">Belum Ada Proyek</h4>
                <p style="color: var(--text-secondary); font-size: 0.85rem; max-width: 250px;">Gunakan formulir di sebelah kiri untuk menambahkan Project ID pertama.</p>
            </div>
        <?php else : ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-secondary); font-weight: 600;">
                            <th style="padding: 0.75rem 1rem;">Project ID</th>
                            <th style="padding: 0.75rem 1rem;">Nama Proyek</th>
                            <th style="padding: 0.75rem 1rem; text-align: center;">Jumlah Data</th>
                            <th style="padding: 0.75rem 1rem;">Tgl Dibuat</th>
                            <th style="padding: 0.75rem 1rem; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project) : ?>
                            <tr style="border-bottom: 1px solid var(--border-color); transition: var(--transition);" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='none'">
                                <td style="padding: 1rem; font-weight: 700; color: var(--accent-primary);">
                                    <?= esc($project['project_id']) ?>
                                </td>
                                <td style="padding: 1rem; font-weight: 500; color: var(--text-primary);">
                                    <?= esc($project['project_name']) ?>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <span class="badge badge-info" style="padding: 0.25rem 0.5rem; border-radius: 8px;">
                                        <?= $project['survey_count'] ?> Data
                                    </span>
                                </td>
                                <td style="padding: 1rem; color: var(--text-secondary); font-size: 0.85rem;">
                                    <?= date('d M Y', strtotime($project['created_at'])) ?>
                                </td>
                                <td style="padding: 1rem; text-align: right; display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center; flex-wrap: wrap;">
                                    <a href="<?= base_url('projects/' . $project['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 0.35rem 0.75rem; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;" title="Detail Proyek">
                                        Detail
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12 5 19 12 12 19"></polyline>
                                        </svg>
                                    </a>

                                    <button type="button" class="btn btn-secondary btn-sm" style="padding: 0.35rem 0.75rem; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem; border-color: rgba(99, 102, 241, 0.3); color: #818cf8;" onclick="editProject(<?= $project['id'] ?>, '<?= esc($project['project_id']) ?>', '<?= esc($project['project_name']) ?>')" title="Edit Proyek">
                                        Edit
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </button>

                                    <form action="<?= base_url('projects/delete/' . $project['id']) ?>" method="post" onsubmit="confirmDeleteProject(event, this);" style="display: inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.35rem 0.75rem; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;" title="Hapus Proyek">
                                            Hapus
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ================= SECTION: PELACAKAN PROYEK BERDASARKAN RENTANG WAKTU ================= -->
<div class="card" style="background: var(--bg-card); padding: 2rem; border: 1px solid rgba(99, 102, 241, 0.15); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
    <h3 class="card-title" style="border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-primary);">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        Lacak Aktivitas Proyek Tergarap
    </h3>
    <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1.5rem; max-width: 700px;">
        Pilih rentang tanggal untuk melihat proyek mana saja yang aktif dikerjakan oleh surveyor dan hitung berapa total data survei yang diunggah dalam periode tersebut.
    </p>

    <form action="<?= base_url('projects') ?>" method="get" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 1.5rem; align-items: end; background: rgba(255,255,255,0.01); border: 1px solid var(--border-color); padding: 1.25rem; border-radius: 12px; margin-bottom: 2rem;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="start_date" class="form-label" style="font-weight: 600;">Tanggal Mulai *</label>
            <input type="date" name="start_date" id="start_date" class="form-control" value="<?= esc($startDate) ?>" required>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label for="end_date" class="form-label" style="font-weight: 600;">Tanggal Selesai *</label>
            <input type="date" name="end_date" id="end_date" class="form-control" value="<?= esc($endDate) ?>" required>
        </div>

        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                Lacak Aktivitas
            </button>
            <?php if ($isTracking) : ?>
                <a href="<?= base_url('projects') ?>" class="btn btn-secondary" style="padding: 0.75rem 1rem;" title="Reset Filter">
                    Reset
                </a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Hasil Pelacakan -->
    <?php if ($isTracking) : ?>
        <div style="animation: slideIn 0.3s ease-out;">
            <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
                <!-- Card Statistik 1 -->
                <div class="card" style="flex: 1; padding: 1.25rem; background: rgba(99, 102, 241, 0.06); border-color: rgba(99, 102, 241, 0.15); display: flex; align-items: center; gap: 1rem;">
                    <div style="background: rgba(99, 102, 241, 0.12); color: var(--accent-primary); padding: 0.5rem; border-radius: 10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">Proyek Aktif</p>
                        <h4 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);"><?= count($trackedProjects) ?> Proyek</h4>
                    </div>
                </div>
                <!-- Card Statistik 2 -->
                <div class="card" style="flex: 1; padding: 1.25rem; background: rgba(16, 185, 129, 0.06); border-color: rgba(16, 185, 129, 0.15); display: flex; align-items: center; gap: 1rem;">
                    <div style="background: rgba(16, 185, 129, 0.12); color: var(--success); padding: 0.5rem; border-radius: 10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <polyline points="9 17 12 12 15 12"></polyline>
                        </svg>
                    </div>
                    <div>
                        <p style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">Data Survei Masuk</p>
                        <h4 style="font-size: 1.5rem; font-weight: 700; color: var(--success);"><?= $totalTrackedSurveys ?> Data</h4>
                    </div>
                </div>
            </div>

            <h4 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-primary); border-left: 3px solid var(--accent-secondary); padding-left: 0.5rem;">
                Daftar Proyek Tergarap (<?= date('d M Y', strtotime($startDate)) ?> s.d. <?= date('d M Y', strtotime($endDate)) ?>)
            </h4>

            <?php if (empty($trackedProjects)) : ?>
                <div style="background: rgba(255,255,255,0.01); border: 1px dashed var(--border-color); padding: 2rem; border-radius: 12px; text-align: center;">
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">Tidak ada aktivitas proyek terdeteksi pada rentang tanggal terpilih.</p>
                </div>
            <?php else : ?>
                <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem;">
                    <?php foreach ($trackedProjects as $p) : ?>
                        <div class="card" style="padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between; border-color: rgba(99, 102, 241, 0.15); transition: var(--transition);">
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                    <span style="font-weight: 700; color: var(--accent-primary); font-size: 0.95rem;"><?= esc($p['project_id']) ?></span>
                                    <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.2); font-size: 0.75rem; font-weight: 600;">
                                        <?= $p['tracked_survey_count'] ?> Survei Baru
                                    </span>
                                </div>
                                <h4 style="font-size: 1.1rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; line-height: 1.3;">
                                    <?= esc($p['project_name']) ?>
                                </h4>
                            </div>
                            <div style="margin-top: 1rem; border-top: 1px solid var(--border-color); padding-top: 0.75rem; text-align: right;">
                                <a href="<?= base_url('projects/' . $p['id']) ?>" style="font-size: 0.85rem; font-weight: 600; color: var(--accent-secondary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem;">
                                    Lihat Data Proyek
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
@keyframes slideIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
function editProject(id, code, name) {
    Swal.fire({
        title: 'Edit Project ID',
        html: `
            <div style="text-align: left;">
                <label style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.35rem; display: block; color: var(--text-primary);">Project ID / Kode *</label>
                <input id="swal-project-id" class="swal2-input" placeholder="Contoh: PRJ-2026-001" value="${code}" style="margin: 0 0 1.25rem 0; width: 100%; box-sizing: border-box; text-transform: uppercase; font-size: 0.9rem; height: 42px; border-radius: 8px;">
                <label style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.35rem; display: block; color: var(--text-primary);">Nama Proyek *</label>
                <input id="swal-project-name" class="swal2-input" placeholder="Contoh: Nama Proyek" value="${name}" style="margin: 0; width: 100%; box-sizing: border-box; font-size: 0.9rem; height: 42px; border-radius: 8px;">
            </div>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan Perubahan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#64748b',
        preConfirm: () => {
            const newCode = document.getElementById('swal-project-id').value.trim();
            const newName = document.getElementById('swal-project-name').value.trim();
            if (!newCode || !newName) {
                Swal.showValidationMessage('Semua kolom wajib diisi!');
                return false;
            }
            return { project_id: newCode, project_name: newName };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `<?= base_url('projects/update/') ?>${id}`;
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'project_id';
            idInput.value = result.value.project_id;
            form.appendChild(idInput);

            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.name = 'project_name';
            nameInput.value = result.value.project_name;
            form.appendChild(nameInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}

function confirmDeleteProject(event, formElement) {
    event.preventDefault();
    Swal.fire({
        title: 'Hapus Project ID?',
        text: "Relasi survei yang terkait proyek ini akan dikosongkan (SET NULL), namun data survei dan gambarnya tetap aman di sistem.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            formElement.submit();
        }
    });
}
</script>

<?= $this->endSection() ?>
