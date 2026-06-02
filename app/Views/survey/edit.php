<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$survey = isset($survey) && is_array($survey) ? $survey : [];
$projects = isset($projects) && is_array($projects) ? $projects : [];
$owners = isset($owners) && is_array($owners) ? $owners : [];
$images = isset($images) && is_array($images) ? $images : [];
$errors = isset($errors) && is_array($errors) ? $errors : [];
$currentRole = $currentRole ?? null;
$currentSurveyor = $currentSurveyor ?? null;
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Proyek Survei</h1>
        <p class="page-subtitle">Perbarui detail proyek survei dan kelola foto lapangan</p>
    </div>
    <a href="<?= base_url('survey/' . $survey['id']) ?>" class="btn btn-secondary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Kembali ke Detail
    </a>
</div>

<?php
$reasonLabelMap = [
    'blur' => 'Foto blur/gelap',
    'document_missing' => 'Dokumen kurang',
    'wrong_location' => 'Lokasi tidak sesuai',
    'wrong_label' => 'Label/nama berkas tidak sesuai',
    'duplicate' => 'Duplikat',
    'incomplete' => 'Data tidak lengkap',
    'other' => 'Lainnya',
];
$storedReasonCodes = [];
if (!empty($survey['qc_reason_codes'])) {
    $decoded = json_decode($survey['qc_reason_codes'], true);
    if (is_array($decoded)) {
        $storedReasonCodes = $decoded;
    }
}
?>

<?php if ($currentRole === 'surveyor' && $survey['status'] === 'Rejected') : ?>
    <div class="card" style="max-width: 850px; margin: 0 auto 1.5rem auto; border-left: 4px solid var(--danger); background: rgba(239, 68, 68, 0.06);">
        <h3 class="card-title" style="margin-bottom: 0.5rem; color: var(--danger);">Perlu Perbaikan</h3>
        <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">Perbaiki data sesuai reason codes dan catatan QC, lalu tekan Resubmit untuk mengirim ulang ke QC.</p>
        <?php if (!empty($storedReasonCodes)) : ?>
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.75rem;">
                <?php foreach ($storedReasonCodes as $code) : ?>
                    <span class="badge" style="background: rgba(239, 68, 68, 0.10); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.22); font-size: 0.75rem; padding: 0.2rem 0.5rem; border-radius: 8px;">
                        <?= esc($reasonLabelMap[$code] ?? $code) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($survey['qc_notes'])) : ?>
            <div style="margin-top: 0.75rem; color: var(--text-primary); font-size: 0.9rem; white-space: pre-wrap;"><?= esc($survey['qc_notes']) ?></div>
        <?php endif; ?>
    </div>
<?php elseif ($currentRole === 'surveyor' && $survey['status'] === 'Draft') : ?>
    <div class="card" style="max-width: 850px; margin: 0 auto 1.5rem auto; border-left: 4px solid rgba(100, 116, 139, 0.8); background: rgba(100, 116, 139, 0.06);">
        <h3 class="card-title" style="margin-bottom: 0.5rem;">Draft</h3>
        <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">Draft belum masuk antrean QC. Tekan Submit untuk mengirim ke QC.</p>
    </div>
<?php endif; ?>

<div class="card" style="max-width: 850px; margin: 0 auto; background: var(--bg-card);">
    <form action="<?= base_url('survey/update/' . $survey['id']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <!-- Survey Details -->
        <div class="grid-3" style="grid-template-columns: 2fr 1fr; margin-bottom: 2rem; gap: 1.5rem;">
            <div class="form-group">
                <label for="project_id" class="form-label">Project ID / Nama Proyek *</label>
                <select name="project_id" id="project_id" class="form-control" required>
                    <option value="">-- Pilih Project ID --</option>
                    <?php foreach ($projects as $proj) : ?>
                        <option value="<?= $proj['id'] ?>" <?= old('project_id', $survey['project_id']) == $proj['id'] ? 'selected' : '' ?>>
                            <?= esc($proj['project_id']) ?> - <?= esc($proj['project_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['project_id'])) : ?>
                    <span style="color: var(--danger); font-size: 0.85rem;"><?= $errors['project_id'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="survey_date" class="form-label">Tanggal Survei *</label>
                <input type="date" name="survey_date" id="survey_date" class="form-control" value="<?= old('survey_date', $survey['survey_date']) ?>" required>
                <?php if (isset($errors['survey_date'])) : ?>
                    <span style="color: var(--danger); font-size: 0.85rem;"><?= $errors['survey_date'] ?></span>
                <?php endif; ?>
            </div>
        </div>

        <?php
        $surveyType = $survey['type'] ?? 'lapangan';
        $isField = $surveyType === 'lapangan';
        $mediaLabel = $isField ? 'Gambar' : 'Berkas/Dokumen';
        ?>

        <!-- Section: Kelola Gambar/Dokumen Lama -->
        <?php if (!empty($images)) : ?>
            <div style="border-top: 1px solid var(--border-color); padding-top: 1.5rem; margin-bottom: 2rem;">
                <h3 class="card-title" style="color: var(--text-primary); margin-bottom: 1rem;"><?= $mediaLabel ?> Saat Ini</h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1.25rem;">Centang berkas yang ingin Anda <strong>hapus</strong> dari proyek ini:</p>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.25rem;">
                    <?php foreach ($images as $img) : ?>
                        <?php
                        $ext = strtolower(pathinfo($img['image_path'], PATHINFO_EXTENSION));
                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                        ?>
                        <div class="card" style="padding: 0.75rem; background: rgba(15, 23, 42, 0.4); border-color: var(--border-color); display: flex; flex-direction: column; gap: 0.5rem; position: relative;">

                            <!-- Thumbnail / File Icon -->
                            <div style="width: 100%; height: 110px; border-radius: 8px; overflow: hidden; background: #000; display: flex; align-items: center; justify-content: center; position: relative;">
                                <?php if ($isImage) : ?>
                                    <img src="<?= base_url($img['image_path']) ?>" alt="<?= esc($img['image_name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else : ?>
                                    <?php
                                    $iconColor = '#94a3b8';
                                    if ($ext === 'pdf') $iconColor = '#ef4444';
                                    elseif (in_array($ext, ['csv', 'gsi', 'txt'])) $iconColor = '#10b981';
                                    elseif (in_array($ext, ['xls', 'xlsx'])) $iconColor = '#22c55e';
                                    elseif (in_array($ext, ['doc', 'docx'])) $iconColor = '#3b82f6';
                                    elseif (in_array($ext, ['zip', 'rar'])) $iconColor = '#f59e0b';
                                    ?>
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="<?= $iconColor ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 5px;">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                    </svg>
                                    <span style="position: absolute; bottom: 5px; right: 5px; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; background: rgba(255,255,255,0.9); padding: 0.1rem 0.3rem; border-radius: 3px; color: #1e293b;"><?= $ext ?></span>
                                <?php endif; ?>
                            </div>

                            <div style="padding: 0.25rem 0;">
                                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--accent-secondary); margin-bottom: 0.25rem;">Label/Nama Berkas:</label>
                                <input type="text" name="existing_image_names[<?= $img['id'] ?>]" class="form-control" style="font-size: 0.8rem; padding: 0.35rem 0.5rem; border-radius: 6px; margin-bottom: 0.35rem;" value="<?= esc($img['image_name']) ?>" required>
                                <p style="color: var(--text-secondary); font-size: 0.7rem;"><?= $isField ? 'Pemilik' : 'Kategori' ?>: <?= esc($img['owner_name']) ?></p>
                            </div>

                            <!-- Checkbox Hapus -->
                            <label style="position: absolute; top: 0.5rem; right: 0.5rem; background: rgba(15, 23, 42, 0.85); border: 1px solid var(--border-color); border-radius: 6px; padding: 0.25rem 0.5rem; display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #f87171; cursor: pointer; transition: var(--transition);">
                                <input type="checkbox" name="delete_images[]" value="<?= $img['id'] ?>" style="accent-color: var(--danger);">
                                <span>Hapus</span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Section: Tambah Gambar/Dokumen Baru (Grouped by Owner/Category) -->
        <div style="border-top: 1px solid var(--border-color); padding-top: 1.5rem; margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <div>
                    <h3 class="card-title" style="color: var(--text-primary); margin-bottom: 0.25rem;">Unggah <?= $mediaLabel ?> Baru (Opsional)</h3>
                    <p style="color: var(--text-secondary); font-size: 0.8rem;"><?= $isField ? 'Kelompokkan foto baru di bawah pemilik tertentu secara bersamaan' : 'Tambahkan laporan/foto baru ke kategori dokumen tertentu' ?></p>
                </div>
                <button type="button" id="btn-add-group" class="btn btn-secondary btn-sm" style="border-color: var(--accent-primary); color: #c084fc; font-weight: 600;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 2px;">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Berkas Baru
                </button>
            </div>

            <!-- Container Kelompok Pemilik Baru -->
            <div id="owner-groups-container">
                <!-- Baris akan ditambahkan secara dinamis di sini -->
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem; flex-wrap: wrap;">
            <a href="<?= base_url('survey/' . $survey['id']) ?>" class="btn btn-secondary">Batal</a>
            <?php if ($currentRole === 'surveyor') : ?>
                <button type="submit" name="action" value="draft" class="btn btn-secondary">Simpan Draft</button>
                <?php if ($survey['status'] === 'Rejected') : ?>
                    <button type="submit" name="action" value="resubmit" class="btn btn-primary">Resubmit ke QC</button>
                <?php else : ?>
                    <button type="submit" name="action" value="submit" class="btn btn-primary">Submit ke QC</button>
                <?php endif; ?>
            <?php else : ?>
                <button type="submit" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Perubahan
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Template HTML Kelompok Baru (Hidden) -->
<div id="group-template" style="display: none;">
    <div class="owner-group-card" data-index="__INDEX__" style="background: var(--bg-group-card); border: 1px solid var(--border-color); padding: 1.5rem; border-radius: 16px; margin-bottom: 1.5rem; position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 0.75rem;">
            <span style="font-weight: 700; color: #a855f7; font-size: 0.95rem;" class="group-title-number">Berkas Baru #__NUMBER__</span>
            <button type="button" class="btn-remove-group btn btn-danger btn-sm" style="padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.8rem;">
                Hapus Berkas
            </button>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; align-items: start;">
            <!-- Pemilik / Kategori -->
            <div class="form-group">
                <label class="form-label" style="font-weight: 600;"><?= $isField ? 'Pemilik Gambar *' : 'Jenis/Kategori Dokumen *' ?></label>
                <?php if ($isField) : ?>
                    <select name="owners_dropdown[__INDEX__]" class="form-control owner-select" required>
                        <option value="">-- Pilih Pemilik --</option>
                        <option value="new">+ Tambah Pemilik Baru</option>
                        <?php foreach ($owners as $owner) : ?>
                            <option value="<?= $owner['id'] ?>"><?= esc($owner['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="new-owner-input-container" style="display: none;">
                        <input type="text" name="owners_new[__INDEX__]" class="form-control" style="margin-top: 0.5rem; border-color: var(--accent-secondary);" placeholder="Masukkan Nama Pemilik Baru">
                    </div>
                <?php else : ?>
                    <select name="doc_category[__INDEX__]" class="form-control category-select" onchange="handleCategoryChange(this, __INDEX__)">
                        <option value="">-- Pilih Jenis Dokumen --</option>
                        <?php if ($surveyType === 'pancang') : ?>
                            <option value="Pile Driving Record (PDR) / Laporan Pancang">Pile Driving Record (PDR) / Laporan Pancang</option>
                            <option value="Pile Layout Drawing / Gambar Denah Pancang">Pile Layout Drawing / Gambar Denah Pancang</option>
                            <option value="PDA Test Report / Hasil Pengujian PDA">PDA Test Report / Hasil Pengujian PDA</option>
                            <option value="Hammer Calibration / Kalibrasi Hammer">Hammer Calibration / Kalibrasi Hammer</option>
                            <option value="Pile Material Certificate / Sertifikat Material">Pile Material Certificate / Sertifikat Material</option>
                            <option value="Site Photos / Dokumentasi Pemancangan">Site Photos / Dokumentasi Pemancangan</option>
                        <?php else : ?>
                            <option value="Leica Raw Coordinate Data (.gsi / .csv)">Leica Raw Coordinate Data (.gsi / .csv)</option>
                            <option value="Stake-out Report / Laporan Stake-out">Stake-out Report / Laporan Stake-out</option>
                            <option value="Situational Map / Gambar Situasi">Situational Map / Gambar Situasi</option>
                            <option value="Instrument Calibration Certificate / Kalibrasi Alat">Instrument Calibration Certificate / Kalibrasi Alat</option>
                            <option value="Surveyor Notes & Field Book / Catatan Lapangan">Surveyor Notes & Field Book / Catatan Lapangan</option>
                            <option value="Site Setup Photos / Dokumentasi Alat Leica">Site Setup Photos / Dokumentasi Alat Leica</option>
                        <?php endif; ?>
                        <option value="lainnya">+ Jenis Berkas Lainnya</option>
                    </select>
                    <div class="custom-category-container" style="display: none; margin-top: 0.5rem; animation: cardSlideIn 0.25s ease;">
                        <input type="text" name="doc_category_custom[__INDEX__]" class="form-control custom-category-input" style="border-color: #0ea5e9;" placeholder="Masukkan Jenis Berkas Baru *">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Unggah File -->
            <div class="form-group">
                <label class="form-label" style="font-weight: 600;">Pilih Berkas *</label>
                <div class="file-upload-box" style="position: relative; border: 2px dashed rgba(255, 255, 255, 0.15); padding: 1.25rem; border-radius: 12px; text-align: center; background: rgba(255,255,255,0.01); transition: var(--transition); cursor: pointer;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-secondary); margin-bottom: 0.25rem; display: inline-block;">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    <div style="font-size: 0.85rem; font-weight: 500; color: var(--text-primary);">Pilih File</div>
                    <div style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.1rem;">Bisa pilih beberapa file sekaligus</div>
                    <input type="file" name="images_group[__INDEX__][]" class="file-input-group" <?= $isField ? 'accept="image/*"' : 'accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.gsi,.csv,.txt"' ?> multiple style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
                </div>
            </div>
        </div>

        <!-- Tempat Pratinjau File Dinamis -->
        <div class="files-list-container" style="display: none; margin-top: 1.25rem; border-top: 1px dashed rgba(255,255,255,0.05); padding-top: 1rem; grid-template-columns: 1fr; gap: 0.5rem;">
            <!-- Preview list di-render di sini via JS -->
        </div>
    </div>
</div>

<script>
    // Category dropdown handler for Pancang/Leica
    function handleCategoryChange(selectElement, index) {
        const parentCard = selectElement.closest('.owner-group-card');
        const customContainer = parentCard.querySelector('.custom-category-container');
        const customInput = parentCard.querySelector('.custom-category-input');

        if (selectElement.value === 'lainnya') {
            customContainer.style.display = 'block';
            customInput.focus();
        } else {
            customContainer.style.display = 'none';
            customInput.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('owner-groups-container');
        const btnAddGroup = document.getElementById('btn-add-group');
        const template = document.getElementById('group-template').innerHTML;
        let groupIndex = 0;

        // Inisialisasi logika event pada kelompok card
        function initGroupEvents(groupElement, index) {
            const select = groupElement.querySelector('.owner-select');
            if (select) {
                const newOwnerContainer = groupElement.querySelector('.new-owner-input-container');
                const newOwnerInput = newOwnerContainer.querySelector('input');

                // Toggle input nama pemilik baru
                select.addEventListener('change', function() {
                    if (this.value === 'new') {
                        newOwnerContainer.style.display = 'block';
                        newOwnerInput.setAttribute('required', 'required');
                        newOwnerInput.focus();
                    } else {
                        newOwnerContainer.style.display = 'none';
                        newOwnerInput.removeAttribute('required');
                        newOwnerInput.value = '';
                    }
                });
            }

            // Event listener saat file baru dipilih
            const fileInput = groupElement.querySelector('.file-input-group');
            const filesListContainer = groupElement.querySelector('.files-list-container');

            fileInput.addEventListener('change', function() {
                filesListContainer.innerHTML = '';
                const files = this.files;

                if (files.length > 0) {
                    filesListContainer.style.display = 'grid';
                    Array.from(files).forEach((file, fileIdx) => {
                        const fileRow = document.createElement('div');
                        fileRow.className = 'file-preview-row';
                        fileRow.style = 'display: flex; align-items: center; gap: 1rem; background: rgba(255,255,255,0.02); border: 1px solid var(--border-color); padding: 0.75rem 1rem; border-radius: 10px; margin-bottom: 0.5rem;';

                        let fileIcon = `
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: var(--accent-primary);">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                    `;

                        if (file.type.startsWith('image/')) {
                            const imgUrl = URL.createObjectURL(file);
                            fileIcon = `<img src="${imgUrl}" style="width: 100%; height: 100%; object-fit: cover;">`;
                        } else if (file.name.endsWith('.pdf')) {
                            fileIcon = `
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #ef4444;">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                        `;
                        }

                        fileRow.innerHTML = `
                        <div style="width: 50px; height: 50px; border-radius: 8px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1); flex-shrink: 0; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.02);">
                            ${fileIcon}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 0.85rem; font-weight: 500; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; margin-bottom: 0.25rem;" title="${escapeHtml(file.name)}">
                                ${escapeHtml(file.name)}
                            </div>
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">
                                ${(file.size / 1024).toFixed(1)} KB
                            </div>
                        </div>
                        <div style="flex: 2;">
                            <input type="text" name="image_names[${index}][]" class="form-control" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;" placeholder="Beri Nama Berkas Secara Manual" value="">
                        </div>
                    `;
                        filesListContainer.appendChild(fileRow);
                    });
                } else {
                    filesListContainer.style.display = 'none';
                }
            });
        }

        function escapeHtml(str) {
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }

        // Tambah kelompok pertama saat tombol tambah ditekan atau di-klik
        btnAddGroup.addEventListener('click', function() {
            let newGroupHtml = template
                .replace(/__INDEX__/g, groupIndex)
                .replace(/__NUMBER__/g, groupIndex + 1);

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = newGroupHtml;
            const newGroupElement = tempDiv.firstElementChild;

            container.appendChild(newGroupElement);
            initGroupEvents(newGroupElement, groupIndex);
            updateGroupOrdering();
            groupIndex++;
        });

        // Delegasi penghapusan kelompok card
        container.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('btn-remove-group')) {
                const groupCard = e.target.closest('.owner-group-card');
                groupCard.style.opacity = '0';
                groupCard.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    groupCard.remove();
                    updateGroupOrdering();
                }, 300);
            }
        });

        function updateGroupOrdering() {
            const groups = container.querySelectorAll('.owner-group-card');
            groups.forEach((group, idx) => {
                group.querySelector('.group-title-number').textContent = `Berkas Baru #${idx + 1}`;
            });
        }
    });
</script>

<?= $this->endSection() ?>