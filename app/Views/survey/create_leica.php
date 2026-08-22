<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$currentRole = $currentRole ?? null;
$currentSurveyor = $currentSurveyor ?? null;
$currentSurveyorDisplay = is_string($currentSurveyor) ? $currentSurveyor : '';
$projects = isset($projects) && is_array($projects) ? $projects : [];
?>

<style>
    .glass-form-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 24px;
        box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.08),
            0 10px 20px -5px rgba(14, 165, 233, 0.04);
        padding: 2.5rem;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .glass-form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, #0ea5e9, #06b6d4, #14b8a6);
    }

    .step-badge {
        background: rgba(14, 165, 233, 0.1);
        border: 1px solid rgba(14, 165, 233, 0.25);
        color: #0ea5e9;
        padding: 0.35rem 0.85rem;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .enterprise-input {
        width: 100%;
        padding: 0.85rem 1.15rem;
        background: rgba(255, 255, 255, 0.9);
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        color: var(--text-primary);
        font-family: var(--font-sans);
        font-size: 0.95rem;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        outline: none;
    }

    .enterprise-input:focus {
        border-color: #0ea5e9;
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.18);
        background: #ffffff;
    }

    .doc-upload-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 250, 252, 0.9) 100%);
        border: 1px solid var(--border-color);
        padding: 1.75rem;
        border-radius: 20px;
        margin-bottom: 1.75rem;
        position: relative;
        transition: var(--transition);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.02);
    }

    .doc-upload-card:hover {
        border-color: rgba(14, 165, 233, 0.25);
        box-shadow: 0 12px 25px -5px rgba(14, 165, 233, 0.06);
        transform: translateY(-2px);
    }

    .upload-zone {
        position: relative;
        border: 2px dashed rgba(14, 165, 233, 0.3);
        padding: 1.5rem;
        border-radius: 14px;
        text-align: center;
        background: rgba(14, 165, 233, 0.01);
        transition: var(--transition);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .upload-zone:hover {
        background: rgba(14, 165, 233, 0.03);
        border-color: #0ea5e9;
        box-shadow: 0 0 15px rgba(14, 165, 233, 0.08);
    }

    .upload-zone svg {
        transition: var(--transition);
        color: var(--text-secondary);
    }

    .upload-zone:hover svg {
        transform: translateY(-3px) scale(1.05);
        color: #0ea5e9;
    }

    .file-preview-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid var(--border-color);
        padding: 0.75rem 1rem;
        border-radius: 12px;
        margin-top: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        animation: cardSlideIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes cardSlideIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
            <span class="step-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="12" cy="12" r="10"></circle>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                Portal Input Leica
            </span>
        </div>
        <h1 class="page-title" style="background: linear-gradient(135deg, #0ea5e9 0%, #14b8a6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 2.25rem;">
            Input Berkas Data Leica
        </h1>
        <p class="page-subtitle">Unggah data koordinat mentah, dokumen stake-out, atau foto instrumen Leica berdasarkan Project ID QC</p>
    </div>

    <a href="<?= base_url('survey/create') ?>" class="btn btn-secondary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Kembali ke Pilihan
    </a>
</div>

<div class="glass-form-card" style="max-width: 900px; margin: 0 auto;">
    <form action="<?= base_url('survey/store/leica') ?>" method="post" enctype="multipart/form-data" id="leica-form">
        <?= csrf_field() ?>

        <!-- ================= SECTION 1: IDENTIFIKASI PROYEK ================= -->
        <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; border-left: 4px solid #0ea5e9; padding-left: 0.75rem; color: var(--text-primary); display: flex; align-items: center; gap: 0.5rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #0ea5e9;">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            1. Identifikasi Proyek & Waktu
        </h3>

        <div class="grid-3" style="grid-template-columns: 2fr 1fr; margin-bottom: 2.5rem; gap: 1.5rem;">
            <div class="form-group">
                <label for="project_id" class="form-label" style="font-weight: 600; margin-bottom: 0.5rem;">Project ID / Proyek Aktif (dibuat QC) *</label>
                <input type="text" id="project_id_search" class="enterprise-input" placeholder="Cari Project ID / Nama Proyek..." autocomplete="off" style="margin-bottom: 0.6rem;">
                <select name="project_id" id="project_id" class="enterprise-input" required>
                    <option value="">-- Pilih Project ID Aktif --</option>
                    <?php foreach ($projects as $proj) : ?>
                        <option value="<?= $proj['id'] ?>" <?= old('project_id') == $proj['id'] ? 'selected' : '' ?>>
                            <?= esc($proj['project_id']) ?> - <?= esc($proj['project_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div id="project_id_counter" style="font-size: 0.82rem; color: var(--text-secondary); margin-top: 0.4rem;"></div>
                <?php if (isset($errors['project_id'])) : ?>
                    <span style="color: var(--danger); font-size: 0.85rem; margin-top: 0.25rem; display: block;"><?= $errors['project_id'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="survey_date" class="form-label" style="font-weight: 600; margin-bottom: 0.5rem;">Tanggal Pengambilan Data *</label>
                <input type="date" name="survey_date" id="survey_date" class="enterprise-input" value="<?= old('survey_date') ?? date('Y-m-d') ?>" required>
                <?php if (isset($errors['survey_date'])) : ?>
                    <span style="color: var(--danger); font-size: 0.85rem; margin-top: 0.25rem; display: block;"><?= $errors['survey_date'] ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- ================= SECTION 2: DOKUMEN & FILE LEICA ================= -->
        <div style="border-top: 1.5px solid var(--border-color); padding-top: 2rem; margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-primary); border-left: 4px solid #14b8a6; padding-left: 0.75rem; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.35rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #14b8a6;">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        2. Unggah Dokumen / File Data Leica
                    </h3>
                    <p style="font-size: 0.825rem; color: var(--text-secondary); margin-left: 1.2rem;">Pilih jenis data Leica, tentukan label berkas, dan unggah file (mendukung koordinat gsi/csv, PDF, atau Gambar)</p>
                </div>

                <button type="button" id="btn-add-doc" class="btn btn-secondary" style="border-color: #0ea5e9; color: #0ea5e9; padding: 0.6rem 1.25rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.85rem;" onmouseover="this.style.background='rgba(14,165,233,0.04)'" onmouseout="this.style.background='none'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Berkas Baru
                </button>
            </div>

            <!-- Container Dokumen Leica -->
            <div id="docs-container">
                <!-- Row Pertama Default -->
                <div class="doc-upload-card" data-index="0">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 0.85rem;">
                        <span style="font-weight: 700; color: #0ea5e9; font-size: 1rem; display: flex; align-items: center; gap: 0.35rem;" class="group-title-number">
                            <span style="background: rgba(14, 165, 233, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">1</span>
                            Berkas Leica #1
                        </span>
                        <button type="button" class="btn-remove-doc btn btn-danger btn-sm" style="display: none; padding: 0.35rem 0.65rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                            Hapus Berkas
                        </button>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.75rem; align-items: start;">
                        <!-- Pemilihan Jenis/Kategori Berkas -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">Jenis/Kategori Dokumen *</label>
                            <select name="doc_category[0]" class="enterprise-input category-select" onchange="handleCategoryChange(this, 0)">
                                <option value="">-- Pilih Jenis Dokumen --</option>
                                <option value="Leica Raw Coordinate Data (.gsi / .csv)">Leica Raw Coordinate Data (.gsi / .csv)</option>
                                <option value="Stake-out Report / Laporan Stake-out">Stake-out Report / Laporan Stake-out</option>
                                <option value="Situational Map / Gambar Situasi">Situational Map / Gambar Situasi</option>
                                <option value="Instrument Calibration Certificate / Kalibrasi Alat">Instrument Calibration Certificate / Kalibrasi Alat</option>
                                <option value="Surveyor Notes & Field Book / Catatan Lapangan">Surveyor Notes & Field Book / Catatan Lapangan</option>
                                <option value="Site Setup Photos / Dokumentasi Alat Leica">Site Setup Photos / Dokumentasi Alat Leica</option>
                                <option value="lainnya">+ Jenis Berkas Lainnya</option>
                            </select>

                            <!-- Custom Category Name (Hidden) -->
                            <div class="custom-category-container" style="display: none; margin-top: 0.75rem; animation: cardSlideIn 0.25s ease;">
                                <input type="text" name="doc_category_custom[0]" class="enterprise-input custom-category-input" style="border-color: #0ea5e9;" placeholder="Masukkan Jenis Berkas Baru *">
                            </div>

                            <!-- Label/Nama Berkas untuk Tampilan Detail -->
                            <div style="margin-top: 1rem;">
                                <label class="form-label" style="font-weight: 600; font-size: 0.85rem; margin-bottom: 0.4rem; display: block;">Nama/Label Berkas *</label>
                                <input type="text" name="doc_label[0]" class="enterprise-input doc-label-input" placeholder="Contoh: Koordinat Leica Sektor B-4">
                            </div>
                        </div>

                        <!-- Upload Area -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">File Dokumen / Koordinat / Foto *</label>

                            <div class="upload-zone" onclick="this.querySelector('input').click()">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary);">Pilih Berkas</div>
                                    <div style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.1rem;">Format: GSI, CSV, TXT, PDF, JPG, PNG, ZIP (Maks 10MB)</div>
                                </div>
                                <input type="file" name="doc_file[0]" class="file-input-item" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.gsi,.csv,.txt" style="display: none;" onchange="handleFileSelected(this, 0)">
                            </div>

                            <div class="file-preview-row" id="file-preview-0" style="display: none;">
                                <!-- Render file detail -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Form Buttons -->
        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2.5rem; border-top: 1.5px solid var(--border-color); padding-top: 1.75rem; flex-wrap: wrap;">
            <a href="<?= base_url('survey/create') ?>" class="btn btn-secondary" style="padding: 0.75rem 1.75rem; border-radius: 10px;">Batal</a>
            <button type="submit" name="action" value="draft" class="btn btn-secondary" style="padding: 0.75rem 2rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.5rem;">
                Simpan Draft
            </button>
            <button type="submit" name="action" value="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #0ea5e9 0%, #14b8a6 100%); border: none; padding: 0.75rem 2rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 15px -3px rgba(14, 165, 233, 0.45);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
                Kirim Laporan Leica
            </button>
        </div>
    </form>
</div>

<!-- ================= TEMPLATE HTML UNTUK DYNAMIC DOC ROW (HIDDEN) ================= -->
<div id="doc-template" style="display: none;">
    <div class="doc-upload-card" data-index="__INDEX__" style="animation: cardSlideIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 0.85rem;">
            <span style="font-weight: 700; color: #0ea5e9; font-size: 1rem; display: flex; align-items: center; gap: 0.35rem;" class="group-title-number">
                <span style="background: rgba(14, 165, 233, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">__NUMBER__</span>
                Berkas Leica #__NUMBER__
            </span>
            <button type="button" class="btn-remove-doc btn btn-danger btn-sm" style="padding: 0.35rem 0.65rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                Hapus Berkas
            </button>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.75rem; align-items: start;">
            <!-- Pemilihan Jenis/Kategori Berkas -->
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">Jenis/Kategori Dokumen *</label>
                <select name="doc_category[__INDEX__]" class="enterprise-input category-select" onchange="handleCategoryChange(this, __INDEX__)">
                    <option value="">-- Pilih Jenis Dokumen --</option>
                    <option value="Leica Raw Coordinate Data (.gsi / .csv)">Leica Raw Coordinate Data (.gsi / .csv)</option>
                    <option value="Stake-out Report / Laporan Stake-out">Stake-out Report / Laporan Stake-out</option>
                    <option value="Situational Map / Gambar Situasi">Situational Map / Gambar Situasi</option>
                    <option value="Instrument Calibration Certificate / Kalibrasi Alat">Instrument Calibration Certificate / Kalibrasi Alat</option>
                    <option value="Surveyor Notes & Field Book / Catatan Lapangan">Surveyor Notes & Field Book / Catatan Lapangan</option>
                    <option value="Site Setup Photos / Dokumentasi Alat Leica">Site Setup Photos / Dokumentasi Alat Leica</option>
                    <option value="lainnya">+ Jenis Berkas Lainnya</option>
                </select>

                <!-- Custom Category Name (Hidden) -->
                <div class="custom-category-container" style="display: none; margin-top: 0.75rem; animation: cardSlideIn 0.25s ease;">
                    <input type="text" name="doc_category_custom[__INDEX__]" class="enterprise-input custom-category-input" style="border-color: #0ea5e9;" placeholder="Masukkan Jenis Berkas Baru *">
                </div>

                <!-- Label/Nama Berkas untuk Tampilan Detail -->
                <div style="margin-top: 1rem;">
                    <label class="form-label" style="font-weight: 600; font-size: 0.85rem; margin-bottom: 0.4rem; display: block;">Nama/Label Berkas *</label>
                    <input type="text" name="doc_label[__INDEX__]" class="enterprise-input doc-label-input" placeholder="Contoh: Koordinat Leica Sektor B-4">
                </div>
            </div>

            <!-- Upload Area -->
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">File Dokumen / Koordinat / Foto *</label>

                <div class="upload-zone" onclick="this.querySelector('input').click()">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    <div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary);">Pilih Berkas</div>
                        <div style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.1rem;">Format: GSI, CSV, TXT, PDF, JPG, PNG, ZIP (Maks 10MB)</div>
                    </div>
                    <input type="file" name="doc_file[__INDEX__]" class="file-input-item" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.gsi,.csv,.txt" style="display: none;" onchange="handleFileSelected(this, __INDEX__)">
                </div>

                <div class="file-preview-row" id="file-preview-__INDEX__" style="display: none;">
                    <!-- Render file detail -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Handler perubahan dropdown kategori dokumen
    function handleCategoryChange(selectElement, index) {
        const parentCard = selectElement.closest('.doc-upload-card');
        const customContainer = parentCard.querySelector('.custom-category-container');
        const customInput = parentCard.querySelector('.custom-category-input');
        const labelInput = parentCard.querySelector('.doc-label-input');

        if (selectElement.value === 'lainnya') {
            customContainer.style.display = 'block';
            customInput.focus();
            labelInput.value = '';
        } else {
            customContainer.style.display = 'none';
            customInput.value = '';

            // Set label default dari kategori yang dipilih
            if (selectElement.value !== '') {
                let categoryName = selectElement.value.split('/')[0].trim();
                labelInput.value = categoryName + ' - Proyek';
            } else {
                labelInput.value = '';
            }
        }
    }

    // Handler file dipilih
    function handleFileSelected(fileInput, index) {
        const parentCard = fileInput.closest('.doc-upload-card');
        const previewRow = parentCard.querySelector('.file-preview-row');
        const file = fileInput.files[0];

        if (file) {
            previewRow.style.display = 'flex';

            let fileIcon = `
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #0ea5e9;">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                </svg>
            `;

            // Tentukan gambar pratinjau jika file bertipe gambar
            if (file.type.startsWith('image/')) {
                const imgUrl = URL.createObjectURL(file);
                fileIcon = `<img src="${imgUrl}" style="width: 100%; height: 100%; object-fit: cover;">`;
            } else if (file.name.endsWith('.pdf')) {
                fileIcon = `
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #ef4444;">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                `;
            } else if (file.name.endsWith('.csv') || file.name.endsWith('.gsi') || file.name.endsWith('.txt')) {
                fileIcon = `
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #10b981;">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                `;
            }

            previewRow.innerHTML = `
                <div style="width: 44px; height: 44px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.02); flex-shrink: 0;">
                    ${fileIcon}
                </div>
                <div style="flex: 1; min-width: 0;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary); text-overflow: ellipsis; overflow: hidden; white-space: nowrap; margin-bottom: 0.15rem;" title="${escapeHtml(file.name)}">
                        ${escapeHtml(file.name)}
                    </div>
                    <div style="font-size: 0.725rem; color: #94a3b8; font-weight: 500;">
                        Ready &bull; ${(file.size / 1024).toFixed(1)} KB
                    </div>
                </div>
            `;
        } else {
            previewRow.style.display = 'none';
        }
    }

    function escapeHtml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const projectSearch = document.getElementById('project_id_search');
        const projectSelect = document.getElementById('project_id');
        const projectCounter = document.getElementById('project_id_counter');

        if (projectSearch && projectSelect) {
            const options = Array.from(projectSelect.options);
            const dataOptions = options.slice(1);
            let filterTimer = null;

            const applyProjectFilter = () => {
                const query = projectSearch.value.trim().toLowerCase();
                const total = dataOptions.length;
                let visibleCount = 0;

                dataOptions.forEach((opt) => {
                    const text = (opt.textContent || '').toLowerCase();
                    const match = opt.selected || query === '' || text.includes(query);
                    opt.hidden = !match;
                    opt.disabled = !match;
                    if (match) visibleCount++;
                });

                if (projectCounter) {
                    if (query === '') {
                        projectCounter.textContent = `Total proyek: ${total}`;
                    } else if (visibleCount === 0) {
                        projectCounter.textContent = `Tidak ada hasil untuk "${projectSearch.value.trim()}"`;
                    } else {
                        projectCounter.textContent = `Menampilkan ${visibleCount} dari ${total}`;
                    }
                }
            };

            projectSearch.addEventListener('input', () => {
                window.clearTimeout(filterTimer);
                filterTimer = window.setTimeout(applyProjectFilter, 80);
            });

            projectSearch.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    projectSearch.value = '';
                    applyProjectFilter();
                }
            });

            applyProjectFilter();
        }

        const container = document.getElementById('docs-container');
        const btnAddDoc = document.getElementById('btn-add-doc');
        const template = document.getElementById('doc-template').innerHTML;
        let docIndex = 0;

        // Tambah baris baru
        btnAddDoc.addEventListener('click', function() {
            docIndex++;
            let newDocHtml = template
                .replace(/__INDEX__/g, docIndex)
                .replace(/__NUMBER__/g, docIndex + 1);

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = newDocHtml;
            const newDocElement = tempDiv.firstElementChild;

            container.appendChild(newDocElement);
            updateDocOrdering();
        });

        // Hapus baris berkas
        container.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('btn-remove-doc')) {
                const docCard = e.target.closest('.doc-upload-card');
                docCard.style.opacity = '0';
                docCard.style.transform = 'translateY(15px)';
                docCard.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                setTimeout(() => {
                    docCard.remove();
                    updateDocOrdering();
                }, 300);
            }
        });

        function updateDocOrdering() {
            const cards = container.querySelectorAll('.doc-upload-card');
            cards.forEach((card, idx) => {
                card.querySelector('.group-title-number').innerHTML = `
                    <span style="background: rgba(14, 165, 233, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">${idx + 1}</span>
                    Berkas Leica #${idx + 1}
                `;
                const btnRemove = card.querySelector('.btn-remove-doc');
                if (cards.length > 1) {
                    btnRemove.style.display = 'block';
                } else {
                    btnRemove.style.display = 'none';
                }
            });
        }
    });
</script>

<?= $this->endSection() ?>