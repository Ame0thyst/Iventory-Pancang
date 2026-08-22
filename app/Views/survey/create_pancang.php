<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$currentRole ??= null;
$currentSurveyor ??= null;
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
            0 10px 20px -5px rgba(139, 92, 246, 0.04);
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
        background: linear-gradient(90deg, #8b5cf6, #a855f7, #c084fc);
    }

    .step-badge {
        background: rgba(139, 92, 246, 0.1);
        border: 1px solid rgba(139, 92, 246, 0.25);
        color: #8b5cf6;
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
        border-color: #8b5cf6;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.18);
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
        border-color: rgba(139, 92, 246, 0.25);
        box-shadow: 0 12px 25px -5px rgba(139, 92, 246, 0.06);
        transform: translateY(-2px);
    }

    .upload-zone {
        position: relative;
        border: 2px dashed rgba(139, 92, 246, 0.3);
        padding: 1.5rem;
        border-radius: 14px;
        text-align: center;
        background: rgba(139, 92, 246, 0.01);
        transition: var(--transition);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .upload-zone:hover {
        background: rgba(139, 92, 246, 0.03);
        border-color: #8b5cf6;
        box-shadow: 0 0 15px rgba(139, 92, 246, 0.08);
    }

    .upload-zone svg {
        transition: var(--transition);
        color: var(--text-secondary);
    }

    .upload-zone:hover svg {
        transform: translateY(-3px) scale(1.05);
        color: #8b5cf6;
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

    /* ================= DOKUMENTASI PANCANG STYLES ================= */
    .dokumentasi-section {
        border-top: 1.5px solid var(--border-color);
        padding-top: 2rem;
        margin-bottom: 2rem;
    }

    .dokumentasi-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.75rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .dokumentasi-title-group h3 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-primary);
        border-left: 4px solid #10b981;
        padding-left: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.35rem;
    }

    .dokumentasi-title-group p {
        font-size: 0.825rem;
        color: var(--text-secondary);
        margin-left: 1.2rem;
    }

    .dokumentasi-upload-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(236, 253, 245, 0.9) 100%);
        border: 2px dashed rgba(16, 185, 129, 0.3);
        padding: 2rem;
        border-radius: 20px;
        margin-bottom: 1.5rem;
        position: relative;
        transition: all 0.3s ease;
    }

    .dokumentasi-upload-card:hover {
        border-color: rgba(16, 185, 129, 0.5);
        background: linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(236, 253, 245, 0.95) 100%);
        box-shadow: 0 10px 30px -5px rgba(16, 185, 129, 0.1);
    }

    .dokumentasi-upload-zone {
        position: relative;
        border: 2px dashed rgba(16, 185, 129, 0.4);
        padding: 2rem;
        border-radius: 14px;
        text-align: center;
        background: rgba(16, 185, 129, 0.02);
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .dokumentasi-upload-zone:hover {
        background: rgba(16, 185, 129, 0.05);
        border-color: #10b981;
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.1);
    }

    .dokumentasi-upload-zone svg {
        transition: all 0.3s ease;
        color: #10b981;
    }

    .dokumentasi-upload-zone:hover svg {
        transform: translateY(-3px) scale(1.05);
    }

    /* Preview Grid untuk Dokumentasi */
    .dokumentasi-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .dokumentasi-preview-item {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        animation: cardSlideIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .dokumentasi-preview-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px -5px rgba(0, 0, 0, 0.08);
    }

    .dokumentasi-preview-image {
        width: 100%;
        height: 140px;
        object-fit: cover;
        display: block;
    }

    .dokumentasi-preview-info {
        padding: 0.75rem;
        border-top: 1px solid var(--border-color);
    }

    .dokumentasi-preview-name {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 0.25rem;
    }

    .dokumentasi-preview-size {
        font-size: 0.7rem;
        color: var(--text-secondary);
    }

    .dokumentasi-preview-remove {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        width: 24px;
        height: 24px;
        background: rgba(239, 68, 68, 0.9);
        color: white;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.75rem;
        transition: all 0.2s ease;
        opacity: 0;
    }

    .dokumentasi-preview-item:hover .dokumentasi-preview-remove {
        opacity: 1;
    }

    .dokumentasi-preview-remove:hover {
        background: rgba(220, 38, 38, 1);
        transform: scale(1.1);
    }

    .dokumentasi-preview-wrapper {
        position: relative;
    }

    /* Label Input untuk setiap foto */
    .dokumentasi-label-input {
        width: 100%;
        padding: 0.4rem 0.5rem;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 0.75rem;
        margin-top: 0.5rem;
        background: #f8fafc;
    }

    .dokumentasi-label-input:focus {
        outline: none;
        border-color: #10b981;
        background: #ffffff;
    }
</style>

<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
            <span class="step-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="9" y1="3" x2="9" y2="21"></line>
                    <line x1="15" y1="3" x2="15" y2="21"></line>
                </svg>
                Portal Input Pancang
            </span>
        </div>
        <h1 class="page-title" style="background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 2.25rem;">
            Input Berkas Data Pancang
        </h1>
        <p class="page-subtitle">Unggah dokumen atau gambar pemancangan (PDR, PDA Test, layout) terverifikasi berdasarkan Project ID QC</p>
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
    <form action="<?= base_url('survey/store/pancang') ?>" method="post" enctype="multipart/form-data" id="pancang-form">
        <?= csrf_field() ?>

        <!-- ================= SECTION 1: IDENTIFIKASI PROYEK ================= -->
        <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; border-left: 4px solid #8b5cf6; padding-left: 0.75rem; color: var(--text-primary); display: flex; align-items: center; gap: 0.5rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #8b5cf6;">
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

        <!-- ================= SECTION 2: DOKUMEN PANCANG ================= -->
        <div style="border-top: 1.5px solid var(--border-color); padding-top: 2rem; margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-primary); border-left: 4px solid #a855f7; padding-left: 0.75rem; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.35rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #a855f7;">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        2. Unggah Dokumen Pancang
                    </h3>
                    <p style="font-size: 0.825rem; color: var(--text-secondary); margin-left: 1.2rem;">Unggah dokumen PD dan dokumentasi foto pancang dalam satu bagian input.</p>
                </div>

                <button type="button" id="btn-add-doc" class="btn btn-secondary" style="border-color: #8b5cf6; color: #8b5cf6; padding: 0.6rem 1.25rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.85rem;" onmouseover="this.style.background='rgba(139,92,246,0.04)'" onmouseout="this.style.background='none'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Berkas Pancang
                </button>
            </div>

            <!-- Container Dokumen Pancang -->
            <div id="docs-container">
                <!-- Row Pertama Default -->
                <div class="doc-upload-card" data-index="0">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 0.85rem;">
                        <span style="font-weight: 700; color: #8b5cf6; font-size: 1rem; display: flex; align-items: center; gap: 0.35rem;" class="group-title-number">
                            <span style="background: rgba(139, 92, 246, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">1</span>
                            Berkas Pancang #1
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
                                <option value="Pile Driving Record (PDR) / Laporan Pancang">Pile Driving Record (PDR) / Laporan Pancang</option>
                                <option value="Pile Layout Drawing / Gambar Denah Pancang">Pile Layout Drawing / Gambar Denah Pancang</option>
                                <option value="PDA Test Report / Hasil Pengujian PDA">PDA Test Report / Hasil Pengujian PDA</option>
                                <option value="Hammer Calibration / Kalibrasi Hammer">Hammer Calibration / Kalibrasi Hammer</option>
                                <option value="Pile Material Certificate / Sertifikat Material">Pile Material Certificate / Sertifikat Material</option>
                                <option value="Site Photos / Dokumentasi Pemancangan">Site Photos / Dokumentasi Pemancangan</option>
                                <option value="lainnya">+ Jenis Berkas Lainnya</option>
                            </select>

                            <!-- Custom Category Name (Hidden) -->
                            <div class="custom-category-container" style="display: none; margin-top: 0.75rem; animation: cardSlideIn 0.25s ease;">
                                <input type="text" name="doc_category_custom[0]" class="enterprise-input custom-category-input" style="border-color: #0ea5e9;" placeholder="Masukkan Jenis Berkas Baru *">
                            </div>

                            <!-- Label/Nama Berkas untuk Tampilan Detail -->
                            <div style="margin-top: 1rem;">
                                <label class="form-label" style="font-weight: 600; font-size: 0.85rem; margin-bottom: 0.4rem; display: block;">Nama/Label Berkas *</label>
                                <input type="text" name="doc_label[0]" class="enterprise-input doc-label-input" placeholder="Contoh: Laporan Pancang Titik P-12">
                            </div>
                        </div>

                        <!-- Upload Area -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">File Dokumen / Foto (PDF/Image) *</label>

                            <div class="upload-zone" onclick="this.querySelector('input').click()">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary);">Pilih Berkas</div>
                                    <div style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.1rem;">Format: JPG, PNG, PDF, DOCX, ZIP (Maks 10MB)</div>
                                </div>
                                <input type="file" name="doc_file[0]" class="file-input-item" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip" style="display: none;" onchange="handleFileSelected(this, 0)">
                            </div>

                            <div class="file-preview-row" id="file-preview-0" style="display: none;">
                                <!-- Render file detail -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="doc-upload-card" style="border-color: rgba(16, 185, 129, 0.25); background: linear-gradient(135deg, rgba(255, 255, 255, 0.96) 0%, rgba(236, 253, 245, 0.92) 100%);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px dashed rgba(16, 185, 129, 0.25); padding-bottom: 0.85rem;">
                    <span style="font-weight: 700; color: #10b981; font-size: 1rem; display: flex; align-items: center; gap: 0.35rem;">
                        <span style="background: rgba(16, 185, 129, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">2</span>
                        Berkas Dokumentasi Pancang #2
                    </span>
                </div>

                <div style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">Input Dokumentasi Pancang</label>
                        <div class="dokumentasi-upload-zone" onclick="document.getElementById('dokumentasi-files').click()">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                            <div>
                                <div style="font-size: 0.9rem; font-weight: 700; color: var(--text-primary);">Klik untuk Pilih Foto Dokumentasi</div>
                                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;">Bisa pilih lebih dari satu foto, lalu beri nama satu per satu seperti input survey lapangan.</div>
                            </div>
                            <input type="file" id="dokumentasi-files" name="dokumentasi_files[]" multiple accept="image/*" style="display: none;" onchange="handleDokumentasiFiles(this)">
                        </div>
                    </div>

                    <div>
                        <div class="dokumentasi-preview-grid" id="dokumentasi-preview-grid">
                            <!-- Preview dokumentasi akan dirender di sini -->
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
            <button type="submit" name="action" value="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%); border: none; padding: 0.75rem 2rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 15px -3px rgba(139, 92, 246, 0.45);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
                Kirim Laporan Pancang
            </button>
        </div>
    </form>
</div>

<!-- ================= TEMPLATE HTML UNTUK DYNAMIC DOC ROW (HIDDEN) ================= -->
<div id="doc-template" style="display: none;">
    <div class="doc-upload-card" data-index="__INDEX__" style="animation: cardSlideIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 0.85rem;">
            <span style="font-weight: 700; color: #8b5cf6; font-size: 1rem; display: flex; align-items: center; gap: 0.35rem;" class="group-title-number">
                <span style="background: rgba(139, 92, 246, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">__NUMBER__</span>
                Berkas Pancang #__NUMBER__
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
                    <option value="Pile Driving Record (PDR) / Laporan Pancang">Pile Driving Record (PDR) / Laporan Pancang</option>
                    <option value="Pile Layout Drawing / Gambar Denah Pancang">Pile Layout Drawing / Gambar Denah Pancang</option>
                    <option value="PDA Test Report / Hasil Pengujian PDA">PDA Test Report / Hasil Pengujian PDA</option>
                    <option value="Hammer Calibration / Kalibrasi Hammer">Hammer Calibration / Kalibrasi Hammer</option>
                    <option value="Pile Material Certificate / Sertifikat Material">Pile Material Certificate / Sertifikat Material</option>
                    <option value="Site Photos / Dokumentasi Pemancangan">Site Photos / Dokumentasi Pemancangan</option>
                    <option value="lainnya">+ Jenis Berkas Lainnya</option>
                </select>

                <!-- Custom Category Name (Hidden) -->
                <div class="custom-category-container" style="display: none; margin-top: 0.75rem; animation: cardSlideIn 0.25s ease;">
                    <input type="text" name="doc_category_custom[__INDEX__]" class="enterprise-input custom-category-input" style="border-color: #0ea5e9;" placeholder="Masukkan Jenis Berkas Baru *">
                </div>

                <!-- Label/Nama Berkas untuk Tampilan Detail -->
                <div style="margin-top: 1rem;">
                    <label class="form-label" style="font-weight: 600; font-size: 0.85rem; margin-bottom: 0.4rem; display: block;">Nama/Label Berkas *</label>
                    <input type="text" name="doc_label[__INDEX__]" class="enterprise-input doc-label-input" placeholder="Contoh: Laporan Pancang Titik P-12">
                </div>
            </div>

            <!-- Upload Area -->
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">File Dokumen / Foto (PDF/Image) *</label>

                <div class="upload-zone" onclick="this.querySelector('input').click()">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    <div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary);">Pilih Berkas</div>
                        <div style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.1rem;">Format: JPG, PNG, PDF, DOCX, ZIP (Maks 10MB)</div>
                    </div>
                    <input type="file" name="doc_file[__INDEX__]" class="file-input-item" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip" style="display: none;" onchange="handleFileSelected(this, __INDEX__)">
                </div>

                <div class="file-preview-row" id="file-preview-__INDEX__" style="display: none;">
                    <!-- Render file detail -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ================= DOKUMENTASI PANCANG FUNCTIONS =================
    let dokumentasiFiles = [];

    function handleDokumentasiFiles(input) {
        const files = Array.from(input.files);

        files.forEach((file) => {
            if (!file.type || !file.type.startsWith('image/')) {
                alert(`File "${file.name}" bukan file gambar.`);
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                alert(`File "${file.name}" terlalu besar (maks 10MB).`);
                return;
            }

            dokumentasiFiles.push({
                file: file,
                label: ''
            });
        });

        syncDokumentasiInputFiles();
        renderDokumentasiFiles();
    }

    function syncDokumentasiInputFiles() {
        const input = document.getElementById('dokumentasi-files');
        const dataTransfer = new DataTransfer();

        dokumentasiFiles.forEach((item) => {
            if (item && item.file) {
                dataTransfer.items.add(item.file);
            }
        });

        input.files = dataTransfer.files;
    }

    function setDokumentasiLabel(index, value) {
        if (dokumentasiFiles[index]) {
            dokumentasiFiles[index].label = value;
        }
    }

    function renderDokumentasiFiles() {
        const grid = document.getElementById('dokumentasi-preview-grid');
        grid.innerHTML = '';

        dokumentasiFiles.forEach((item, index) => {
            const file = item.file;
            const previewItem = document.createElement('div');
            previewItem.className = 'dokumentasi-preview-item';

            const imageUrl = URL.createObjectURL(file);
            previewItem.innerHTML = `
                <div class="dokumentasi-preview-wrapper">
                    <img src="${imageUrl}" class="dokumentasi-preview-image" alt="${escapeHtml(file.name)}">
                    <button type="button" class="dokumentasi-preview-remove" onclick="removeDokumentasiFile(${index})">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="dokumentasi-preview-info">
                    <div class="dokumentasi-preview-name" title="${escapeHtml(file.name)}">${escapeHtml(file.name)}</div>
                    <div class="dokumentasi-preview-size">${(file.size / 1024).toFixed(1)} KB</div>
                    <input type="text" name="dokumentasi_labels[]" class="dokumentasi-label-input" placeholder="Nama/Label Foto..." value="${escapeHtml(item.label || '')}" oninput="setDokumentasiLabel(${index}, this.value)">
                </div>
            `;
            grid.appendChild(previewItem);
        });
    }

    function removeDokumentasiFile(index) {
        if (index < 0 || index >= dokumentasiFiles.length) {
            return;
        }

        dokumentasiFiles.splice(index, 1);
        syncDokumentasiInputFiles();
        renderDokumentasiFiles();
    }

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
                // Hapus deskripsi bahasa indonesia/kategori yang panjang, ambil intinya saja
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
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #8b5cf6;">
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
                    <span style="background: rgba(139, 92, 246, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">${idx + 1}</span>
                    Berkas Pancang #${idx + 1}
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
