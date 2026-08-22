<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$currentRole ??= null;
$currentSurveyor ??= null;
$currentSurveyorDisplay = is_string($currentSurveyor) ? $currentSurveyor : '';
$owners = isset($owners) && is_array($owners) ? $owners : [];
$projects = isset($projects) && is_array($projects) ? $projects : [];
?>

<!-- Custom Styles for Bombastic UI -->
<style>
    .glass-form-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 24px;
        box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.08),
            0 10px 20px -5px rgba(99, 102, 241, 0.04);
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
        background: linear-gradient(90deg, #2563eb, #a855f7, #0ea5e9);
    }

    .step-badge {
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
        border: 1px solid rgba(168, 85, 247, 0.25);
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
        border-color: #a855f7;
        box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.18);
        background: #ffffff;
    }

    .futuristic-owner-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 250, 252, 0.9) 100%);
        border: 1px solid var(--border-color);
        padding: 1.75rem;
        border-radius: 20px;
        margin-bottom: 1.75rem;
        position: relative;
        transition: var(--transition);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.02);
    }

    .futuristic-owner-card:hover {
        border-color: rgba(168, 85, 247, 0.25);
        box-shadow: 0 12px 25px -5px rgba(168, 85, 247, 0.06);
        transform: translateY(-2px);
    }

    .upload-zone {
        position: relative;
        border: 2px dashed rgba(168, 85, 247, 0.3);
        padding: 1.5rem;
        border-radius: 14px;
        text-align: center;
        background: rgba(168, 85, 247, 0.01);
        transition: var(--transition);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .upload-zone:hover {
        background: rgba(168, 85, 247, 0.03);
        border-color: #a855f7;
        box-shadow: 0 0 15px rgba(168, 85, 247, 0.08);
    }

    .upload-zone:hover svg {
        transform: translateY(-3px) scale(1.05);
        color: #a855f7;
    }

    .upload-zone svg {
        transition: var(--transition);
        color: var(--text-secondary);
    }

    .file-preview-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid var(--border-color);
        padding: 0.75rem 1rem;
        border-radius: 12px;
        margin-bottom: 0.65rem;
        animation: cardSlideIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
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

<!-- Header Premium -->
<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
            <span class="step-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
                Portal Input Surveyor
            </span>
        </div>
        <h1 class="page-title" style="background: var(--accent-gradient); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 2.25rem;">
            Input Hasil Survei Lapangan
        </h1>
        <p class="page-subtitle">Laporkan berkas data lapangan terverifikasi ke sistem Quality Control (QC)</p>
    </div>

    <a href="<?= base_url('/') ?>" class="btn btn-secondary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Kembali ke Dashboard
    </a>
</div>

<!-- Progress Visualizer (Steps Tracker) -->
<div style="max-width: 900px; margin: 0 auto 2.5rem auto; display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
    <!-- Step 1 Info -->
    <div style="display: flex; align-items: center; gap: 1rem; background: rgba(37, 99, 235, 0.05); border: 1.5px solid rgba(37, 99, 235, 0.15); padding: 1.25rem 1.5rem; border-radius: 16px;">
        <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--accent-gradient); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white;">1</div>
        <div>
            <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--text-primary);">Identifikasi Survei</h4>
            <p style="font-size: 0.75rem; color: var(--text-secondary);">Pemilihan Project ID QC & Tanggal</p>
        </div>
    </div>
    <!-- Step 2 Info -->
    <div style="display: flex; align-items: center; gap: 1rem; background: rgba(168, 85, 247, 0.05); border: 1.5px dashed rgba(168, 85, 247, 0.2); padding: 1.25rem 1.5rem; border-radius: 16px;">
        <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #a855f7 0%, #c084fc 100%); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white;">2</div>
        <div>
            <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--text-primary);">Dokumentasi Gambar</h4>
            <p style="font-size: 0.75rem; color: var(--text-secondary);">Kelompok Berkas & Penamaan Manual</p>
        </div>
    </div>
</div>

<!-- Form Card Utama -->
<div class="glass-form-card" style="max-width: 900px; margin: 0 auto;">
    <form action="<?= base_url('survey/store') ?>" method="post" enctype="multipart/form-data" id="survey-form">
        <?= csrf_field() ?>

        <!-- ================= SECTION 1: SURVEY DETAILS ================= -->
        <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; border-left: 4px solid var(--accent-primary); padding-left: 0.75rem; color: var(--text-primary); display: flex; align-items: center; gap: 0.5rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            1. Informasi Identifikasi & Waktu
        </h3>

        <div class="grid-3" style="grid-template-columns: 2fr 1fr; margin-bottom: 2.5rem; gap: 1.5rem;">
            <!-- Project ID Dropdown -->
            <div class="form-group">
                <label for="project_id" class="form-label" style="font-weight: 600; margin-bottom: 0.5rem;">Project ID / Proyek Aktif *</label>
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

            <!-- Survey Date Input -->
            <div class="form-group">
                <label for="survey_date" class="form-label" style="font-weight: 600; margin-bottom: 0.5rem;">Tanggal Pengambilan Data *</label>
                <input type="date" name="survey_date" id="survey_date" class="enterprise-input" value="<?= old('survey_date') ?? date('Y-m-d') ?>" required>
                <?php if (isset($errors['survey_date'])) : ?>
                    <span style="color: var(--danger); font-size: 0.85rem; margin-top: 0.25rem; display: block;"><?= $errors['survey_date'] ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- ================= SECTION 2: IMAGES DOCUMENTATION ================= -->
        <div style="border-top: 1.5px solid var(--border-color); padding-top: 2rem; margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-primary); border-left: 4px solid #a855f7; padding-left: 0.75rem; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.35rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #a855f7;">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                            <circle cx="12" cy="13" r="4"></circle>
                        </svg>
                        2. Kelompok Berkas & Foto Lapangan
                    </h3>
                    <p style="font-size: 0.825rem; color: var(--text-secondary); margin-left: 1.2rem;">Unggah gambar lapangan terorganisir per kelompok pemilik lahan/gambar</p>
                </div>

                <button type="button" id="btn-add-group" class="btn btn-secondary" style="border-color: #a855f7; color: #a855f7; padding: 0.6rem 1.25rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.85rem;" onmouseover="this.style.background='rgba(168,85,247,0.04)'" onmouseout="this.style.background='none'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Kelompok Pemilik
                </button>
            </div>

            <!-- Container Kelompok Pemilik -->
            <div id="owner-groups-container">
                <!-- Kelompok Pertama Default -->
                <div class="futuristic-owner-card" data-index="0">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 0.85rem;">
                        <span style="font-weight: 700; color: #a855f7; font-size: 1rem; display: flex; align-items: center; gap: 0.35rem;" class="group-title-number">
                            <span style="background: rgba(168, 85, 247, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">1</span>
                            Kelompok Pemilik Lahan #1
                        </span>
                        <button type="button" class="btn-remove-group btn btn-danger btn-sm" style="display: none; padding: 0.35rem 0.65rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                            Hapus Kelompok
                        </button>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.75rem; align-items: start;">
                        <!-- Pemilik -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">Pemilik Gambar *</label>
                            <select name="owners_dropdown[0]" class="enterprise-input owner-select" required>
                                <option value="">-- Pilih Pemilik Terdaftar --</option>
                                <option value="new" style="font-weight: bold; color: var(--accent-primary);">+ Tambah Pemilik Baru</option>
                                <?php foreach ($owners as $owner) : ?>
                                    <option value="<?= $owner['id'] ?>"><?= esc($owner['name']) ?></option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Input Pemilik Baru (Hidden) -->
                            <div class="new-owner-input-container" style="display: none; margin-top: 0.75rem; animation: cardSlideIn 0.25s ease;">
                                <input type="text" name="owners_new[0]" class="enterprise-input" style="border-color: #0ea5e9;" placeholder="Masukkan Nama Pemilik Baru *">
                            </div>
                        </div>

                        <!-- Unggah Multi File -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">Pilih Gambar Lapangan *</label>

                            <div class="upload-zone" onclick="this.querySelector('input').click()">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary);">Pilih Berkas</div>
                                    <div style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.1rem;">Bisa mengunggah multi-gambar sekaligus</div>
                                </div>
                                <input type="file" name="images_group[0][]" class="file-input-group" accept="image/*" multiple style="display: none;">
                            </div>
                        </div>
                    </div>

                    <!-- Tempat Pratinjau File Dinamis -->
                    <div class="files-list-container" style="display: none; margin-top: 1.5rem; border-top: 1px dashed var(--border-color); padding-top: 1.25rem; grid-template-columns: 1fr; gap: 0.65rem;">
                        <!-- JS akan merender file row di sini -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Form Buttons -->
        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2.5rem; border-top: 1.5px solid var(--border-color); padding-top: 1.75rem; flex-wrap: wrap;">
            <a href="<?= base_url('/') ?>" class="btn btn-secondary" style="padding: 0.75rem 1.75rem; border-radius: 10px;">Batal</a>
            <button type="submit" name="action" value="draft" class="btn btn-secondary" style="padding: 0.75rem 2rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.5rem;">
                Simpan Draft
            </button>
            <button type="submit" name="action" value="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 15px -3px rgba(99, 102, 241, 0.45);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
                Kirim Laporan Survei
            </button>
        </div>
    </form>
</div>

<!-- ================= TEMPLATE HTML UNTUK DYNAMIC OWNER GROUP (HIDDEN) ================= -->
<div id="group-template" style="display: none;">
    <div class="futuristic-owner-card" data-index="__INDEX__" style="animation: cardSlideIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 0.85rem;">
            <span style="font-weight: 700; color: #a855f7; font-size: 1rem; display: flex; align-items: center; gap: 0.35rem;" class="group-title-number">
                <span style="background: rgba(168, 85, 247, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">__NUMBER__</span>
                Kelompok Pemilik Lahan #__NUMBER__
            </span>
            <button type="button" class="btn-remove-group btn btn-danger btn-sm" style="padding: 0.35rem 0.65rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                Hapus Kelompok
            </button>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.75rem; align-items: start;">
            <!-- Pemilik -->
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">Pemilik Gambar *</label>
                <select name="owners_dropdown[__INDEX__]" class="enterprise-input owner-select" required>
                    <option value="">-- Pilih Pemilik Terdaftar --</option>
                    <option value="new" style="font-weight: bold; color: var(--accent-primary);">+ Tambah Pemilik Baru</option>
                    <?php foreach ($owners as $owner) : ?>
                        <option value="<?= $owner['id'] ?>"><?= esc($owner['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- Input Pemilik Baru (Hidden) -->
                <div class="new-owner-input-container" style="display: none; margin-top: 0.75rem; animation: cardSlideIn 0.25s ease;">
                    <input type="text" name="owners_new[__INDEX__]" class="enterprise-input" style="border-color: #0ea5e9;" placeholder="Masukkan Nama Pemilik Baru *">
                </div>
            </div>

            <!-- Unggah Multi File -->
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; display: block;">Pilih Gambar Lapangan *</label>

                <div class="upload-zone" onclick="this.querySelector('input').click()">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    <div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary);">Pilih Berkas</div>
                        <div style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.1rem;">Bisa mengunggah multi-gambar sekaligus</div>
                    </div>
                    <input type="file" name="images_group[__INDEX__][]" class="file-input-group" accept="image/*" multiple style="display: none;">
                </div>
            </div>
        </div>

        <!-- Tempat Pratinjau File Dinamis -->
        <div class="files-list-container" style="display: none; margin-top: 1.5rem; border-top: 1px dashed var(--border-color); padding-top: 1.25rem; grid-template-columns: 1fr; gap: 0.65rem;">
            <!-- JS akan merender file row di sini -->
        </div>
    </div>
</div>

<!-- ================= DYNAMIC JS ACTIONS ================= -->
<script>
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

        const container = document.getElementById('owner-groups-container');
        const btnAddGroup = document.getElementById('btn-add-group');
        const template = document.getElementById('group-template').innerHTML;
        let groupIndex = 0;

        // Inisialisasi logika event pada kelompok card
        function initGroupEvents(groupElement, index) {
            const select = groupElement.querySelector('.owner-select');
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

            // Event listener saat file dipilih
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

                        const imgUrl = URL.createObjectURL(file);

                        fileRow.innerHTML = `
                        <!-- Small Premium Preview Circle -->
                        <div style="width: 48px; height: 48px; border-radius: 10px; overflow: hidden; border: 1.5px solid rgba(168, 85, 247, 0.2); flex-shrink: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                            <img src="${imgUrl}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        
                        <!-- Metadata Column -->
                        <div style="flex: 1.5; min-width: 0;">
                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary); text-overflow: ellipsis; overflow: hidden; white-space: nowrap; margin-bottom: 0.15rem;" title="${escapeHtml(file.name)}">
                                ${escapeHtml(file.name)}
                            </div>
                            <div style="font-size: 0.725rem; color: #94a3b8; font-weight: 500; display: inline-flex; align-items: center; gap: 0.2rem;">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="color: #10b981;">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Ready &bull; ${(file.size / 1024).toFixed(1)} KB
                            </div>
                        </div>
                        
                        <!-- Manual Name Form Input (Required) -->
                        <div style="flex: 2;">
                            <input type="text" name="image_names[${index}][]" class="enterprise-input" style="font-size: 0.85rem; padding: 0.55rem 0.85rem; border-color: rgba(168, 85, 247, 0.25); background: #ffffff;" placeholder="Ketik Nama/Label Gambar Secara Manual" value="">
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

        // Inisialisasi kelompok default pertama
        initGroupEvents(container.querySelector('.futuristic-owner-card'), 0);

        // Tambah kelompok baru
        btnAddGroup.addEventListener('click', function() {
            groupIndex++;
            let newGroupHtml = template
                .replace(/__INDEX__/g, groupIndex)
                .replace(/__NUMBER__/g, groupIndex + 1);

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = newGroupHtml;
            const newGroupElement = tempDiv.firstElementChild;

            container.appendChild(newGroupElement);
            initGroupEvents(newGroupElement, groupIndex);
            updateGroupOrdering();
        });

        // Delegasi penghapusan kelompok card
        container.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('btn-remove-group')) {
                const groupCard = e.target.closest('.futuristic-owner-card');
                groupCard.style.opacity = '0';
                groupCard.style.transform = 'translateY(15px)';
                groupCard.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                setTimeout(() => {
                    groupCard.remove();
                    updateGroupOrdering();
                }, 300);
            }
        });

        function updateGroupOrdering() {
            const groups = container.querySelectorAll('.futuristic-owner-card');
            groups.forEach((group, idx) => {
                group.querySelector('.group-title-number').innerHTML = `
                <span style="background: rgba(168, 85, 247, 0.1); width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">${idx + 1}</span>
                Kelompok Pemilik Lahan #${idx + 1}
            `;
                const btnRemove = group.querySelector('.btn-remove-group');
                if (groups.length > 1) {
                    btnRemove.style.display = 'block';
                } else {
                    btnRemove.style.display = 'none';
                }
            });
        }
    });
</script>

<?= $this->endSection() ?>
