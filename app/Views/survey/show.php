<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$survey = isset($survey) && is_array($survey) ? $survey : [];
$currentRole = isset($currentRole) ? $currentRole : '';
$currentSurveyor = isset($currentSurveyor) ? $currentSurveyor : '';
?>

<!-- Review Status Header Banner -->
<div style="margin-bottom: 2rem;">
    <?php
    $statusColor = '#fbbf24'; // Pending
    $statusBg = 'rgba(245, 158, 11, 0.08)';
    $statusBorder = 'rgba(245, 158, 11, 0.2)';
    $statusText = 'Menunggu Evaluasi (Pending Review)';

    if ($survey['status'] === 'Approved') {
        $statusColor = '#34d399'; // Approved
        $statusBg = 'rgba(16, 185, 129, 0.08)';
        $statusBorder = 'rgba(16, 185, 129, 0.2)';
        $statusText = 'Disetujui oleh Quality Control (Approved)';
    } elseif ($survey['status'] === 'Draft') {
        $statusColor = '#94a3b8'; // Draft
        $statusBg = 'rgba(100, 116, 139, 0.06)';
        $statusBorder = 'rgba(100, 116, 139, 0.25)';
        $statusText = 'Draft (Belum di-submit ke QC)';
    } elseif ($survey['status'] === 'Rejected') {
        $statusColor = '#f87171'; // Rejected
        $statusBg = 'rgba(239, 68, 68, 0.08)';
        $statusBorder = 'rgba(239, 68, 68, 0.2)';
        $statusText = 'Ditolak oleh Quality Control (Rejected)';
    }
    ?>
    <div style="background: <?= $statusBg ?>; border: 1px solid <?= $statusBorder ?>; padding: 1rem 1.5rem; border-radius: 14px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <span style="display: inline-block; width: 10px; height: 10px; background: <?= $statusColor ?>; border-radius: 50%; box-shadow: 0 0 10px <?= $statusColor ?>; <?php if ($survey['status'] === 'Pending') echo 'animation: pulse 1.5s infinite;'; ?>"></span>
            <span style="font-weight: 600; font-size: 0.95rem; color: <?= $statusColor ?>;"><?= $statusText ?></span>
        </div>
        <div style="font-size: 0.85rem; color: var(--text-secondary);">
            Surveyor: <strong style="color: var(--text-primary);"><?= esc($survey['surveyor_name']) ?></strong>
        </div>
    </div>

    <?php if ($currentRole === 'surveyor' && $survey['status'] === 'Draft') : ?>
        <div class="card" style="margin-top: 1rem; border-left: 4px solid <?= $statusColor ?>; background: rgba(255,255,255,0.01); padding: 1.25rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; color: <?= $statusColor ?>; margin-bottom: 0.5rem;">Draft</h4>
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">Draft belum masuk antrean QC. Buka Edit Survei lalu Submit ke QC.</p>
        </div>
    <?php elseif ($currentRole === 'surveyor' && $survey['status'] === 'Rejected') : ?>
        <div class="card" style="margin-top: 1rem; border-left: 4px solid <?= $statusColor ?>; background: rgba(255,255,255,0.01); padding: 1.25rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; color: <?= $statusColor ?>; margin-bottom: 0.5rem;">Perlu Perbaikan</h4>
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">Perbaiki sesuai reason codes dan catatan QC, lalu lakukan Resubmit dari halaman Edit.</p>
        </div>
    <?php endif; ?>

    <!-- QC Notes Display -->
    <?php if (!empty($survey['qc_notes'])) : ?>
        <div class="card" style="margin-top: 1rem; border-left: 4px solid <?= $statusColor ?>; background: rgba(255,255,255,0.01); padding: 1.25rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; color: <?= $statusColor ?>; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                Catatan Evaluasi QC:
            </h4>
            <p style="color: var(--text-primary); font-size: 0.95rem; line-height: 1.5; font-style: italic; white-space: pre-wrap;"><?= esc($survey['qc_notes']) ?></p>
        </div>
    <?php endif; ?>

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
    <?php if (!empty($storedReasonCodes)) : ?>
        <div class="card" style="margin-top: 1rem; border-left: 4px solid <?= $statusColor ?>; background: rgba(255,255,255,0.01); padding: 1.25rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; color: <?= $statusColor ?>; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4"></path>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
                Reason Codes:
            </h4>
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                <?php foreach ($storedReasonCodes as $code) : ?>
                    <span class="badge" style="background: rgba(239, 68, 68, 0.10); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.22); font-size: 0.75rem; padding: 0.2rem 0.5rem; border-radius: 8px;">
                        <?= esc($reasonLabelMap[$code] ?? $code) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="page-header" style="margin-top: 1.5rem; margin-bottom: 2rem;">
    <div>
        <span class="badge badge-info" style="margin-bottom: 0.5rem;">Detail Proyek Survei</span>
        <h1 class="page-title" style="color: var(--text-primary);">
            <?php if (!empty($survey['project_id_code'])) : ?>
                <span style="color: var(--text-secondary); font-weight: 500;">[<?= esc($survey['project_id_code']) ?>]</span>
            <?php endif; ?>
            <?= esc($survey['project_name']) ?>
        </h1>
        <p class="page-subtitle" style="display: flex; flex-direction: column; gap: 0.25rem;">
            <span>Dilaksanakan pada tanggal: <strong><?= date('d F Y', strtotime($survey['survey_date'])) ?></strong></span>
            <span style="font-size: 0.85rem; color: var(--text-secondary); display: inline-flex; align-items: center; gap: 0.35rem; margin-top: 0.15rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.7;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                Diinput pada: <?= date('d F Y H:i:s', strtotime($survey['created_at'])) ?> (<?= time_ago($survey['created_at']) ?>)
            </span>
        </p>
    </div>
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="<?= base_url('/') ?>" class="btn btn-secondary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali
        </a>

        <!-- Aksi Khusus QC / Supervisor: Unduh Berkas ZIP -->
        <?php if ($currentRole === 'qc' || $currentRole === 'supervisor') : ?>
            <a href="<?= base_url('survey/download-zip/' . $survey['id']) ?>" class="btn btn-secondary" style="border-color: rgba(168, 85, 247, 0.3); color: #c084fc; display: inline-flex; align-items: center; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                Unduh Semua Berkas (ZIP)
            </a>
        <?php endif; ?>

        <!-- Aksi Khusus Surveyor / QC -->
        <?php if (($currentRole === 'surveyor' && $survey['surveyor_name'] === $currentSurveyor) || $currentRole === 'qc') : ?>
            <a href="<?= base_url('survey/edit/' . $survey['id']) ?>" class="btn btn-secondary" style="border-color: rgba(99, 102, 241, 0.3); color: #818cf8;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Edit Survei
            </a>

            <form action="<?= base_url('survey/delete/' . $survey['id']) ?>" method="post" onsubmit="confirmDelete(event, this);" style="display: inline;">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                    Hapus
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($groupedImages)) : ?>
    <div class="empty-state">
        <div class="empty-icon">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <h3 class="card-title">Tidak Ada Gambar</h3>
        <p class="empty-text">Belum ada gambar survei yang diunggah untuk proyek ini.</p>
    </div>
<?php else : ?>
    <!-- Looping Kelompok Gambar Berdasarkan Pemilik -->
    <?php
    $isFieldSurvey = !isset($survey['type']) || $survey['type'] === 'lapangan';
    $badgeText = $isFieldSurvey ? 'Gambar' : 'Berkas';
    ?>
    <?php foreach ($groupedImages as $ownerName => $images) : ?>
        <div class="owner-group" style="margin-bottom: 2.5rem;">
            <h2 class="owner-group-title">
                <?php if ($isFieldSurvey) : ?>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-secondary);">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Pemilik Lahan: <?= esc($ownerName) ?></span>
                <?php else : ?>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #a855f7;">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    <span>Sumber Data: <?= esc($ownerName) ?></span>
                <?php endif; ?>
                <span class="badge badge-info"><?= count($images) ?> <?= $badgeText ?></span>
            </h2>

            <div class="gallery-grid">
                <?php foreach ($images as $img) : ?>
                    <?php
                    $ext = strtolower(pathinfo($img['image_path'], PATHINFO_EXTENSION));
                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                    ?>
                    <div class="gallery-item">
                        <?php if ($isImage) : ?>
                            <div class="gallery-img-wrapper" style="cursor: pointer;" onclick="openImageModal('<?= base_url($img['image_path']) ?>', '<?= esc($img['image_name']) ?>')">
                                <img src="<?= base_url($img['image_path']) ?>" alt="<?= esc($img['image_name']) ?>" class="gallery-img" loading="lazy">
                            </div>
                        <?php else : ?>
                            <!-- Premium Document Card -->
                            <?php
                            $iconColor = '#64748b';
                            $bgColor = 'rgba(100, 116, 139, 0.05)';
                            $borderColor = 'rgba(100, 116, 139, 0.15)';
                            $svgIcon = '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>';

                            if ($ext === 'pdf') {
                                $iconColor = '#ef4444';
                                $bgColor = 'rgba(239, 68, 68, 0.06)';
                                $borderColor = 'rgba(239, 68, 68, 0.2)';
                            } elseif (in_array($ext, ['csv', 'gsi', 'txt'])) {
                                $iconColor = '#10b981';
                                $bgColor = 'rgba(16, 185, 129, 0.06)';
                                $borderColor = 'rgba(16, 185, 129, 0.2)';
                            } elseif (in_array($ext, ['xls', 'xlsx'])) {
                                $iconColor = '#22c55e';
                                $bgColor = 'rgba(34, 197, 94, 0.06)';
                                $borderColor = 'rgba(34, 197, 94, 0.2)';
                            } elseif (in_array($ext, ['doc', 'docx'])) {
                                $iconColor = '#3b82f6';
                                $bgColor = 'rgba(59, 130, 246, 0.06)';
                                $borderColor = 'rgba(59, 130, 246, 0.2)';
                            } elseif (in_array($ext, ['zip', 'rar'])) {
                                $iconColor = '#f59e0b';
                                $bgColor = 'rgba(245, 158, 11, 0.06)';
                                $borderColor = 'rgba(245, 158, 11, 0.2)';
                            }
                            ?>
                            <div class="gallery-img-wrapper" style="cursor: pointer; display: flex; align-items: center; justify-content: center; background: <?= $bgColor ?>; border-bottom: 1.5px solid <?= $borderColor ?>; transition: var(--transition);" onclick="window.open('<?= base_url($img['image_path']) ?>', '_blank')">
                                <div style="color: <?= $iconColor ?>; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                                    <?= $svgIcon ?>
                                    <span style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; background: rgba(255,255,255,0.8); padding: 0.15rem 0.4rem; border-radius: 4px; border: 1px solid rgba(0,0,0,0.06); color: var(--text-primary);"><?= $ext ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="gallery-info" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 100px;">
                            <div>
                                <h4 class="gallery-label" title="<?= esc($img['image_name']) ?>"><?= esc($img['image_name']) ?></h4>
                                <p class="gallery-sub">Diunggah: <?= date('d/m/Y H:i', strtotime($img['created_at'])) ?></p>
                            </div>
                            <?php if (!$isImage) : ?>
                                <a href="<?= base_url($img['image_path']) ?>" target="_blank" class="btn btn-secondary btn-sm" style="margin-top: 0.75rem; font-size: 0.75rem; padding: 0.35rem 0.75rem; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem; width: 100%;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                    <span>Unduh File</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- ================= QC VERIFICATION FORM PANEL ================= -->
<?php if ($currentRole === 'qc' || $currentRole === 'supervisor') : ?>
    <div class="card" style="margin-top: 3.5rem; border: 1px solid rgba(99, 102, 241, 0.25); background: rgba(30, 41, 59, 0.9); box-shadow: 0 15px 30px rgba(0,0,0,0.3);">
        <h3 class="card-title" style="border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-primary);">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <?= $currentRole === 'supervisor' ? 'Panel Evaluasi & Override Supervisor' : 'Panel Evaluasi & Verifikasi QC' ?>
        </h3>

        <?php
        $currentStatus = old('status', $survey['status']);
        $oldReasonCodes = old('reason_codes');
        $selectedReasonCodes = is_array($oldReasonCodes) ? $oldReasonCodes : ($storedReasonCodes ?? []);
        ?>

        <form action="<?= base_url('survey/verify/' . $survey['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: flex-start;">
                <!-- Status Choice -->
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600;">Status Keputusan *</label>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 0.5rem;">
                        <!-- Radio Approved -->
                        <label style="display: flex; align-items: center; gap: 0.75rem; border: 2px solid <?= $currentStatus === 'Approved' ? 'var(--success)' : 'var(--border-color)' ?>; background: rgba(16, 185, 129, 0.03); padding: 0.85rem 1.25rem; border-radius: 10px; cursor: pointer; transition: var(--transition);" id="label-verify-approved">
                            <input type="radio" name="status" value="Approved" id="verify-approved" <?= $currentStatus === 'Approved' ? 'checked' : '' ?> style="accent-color: var(--success);" required>
                            <span style="font-weight: 600; color: var(--success);">SETUJUI (Approve)</span>
                        </label>

                        <!-- Radio Rejected -->
                        <label style="display: flex; align-items: center; gap: 0.75rem; border: 2px solid <?= $currentStatus === 'Rejected' ? 'var(--danger)' : 'var(--border-color)' ?>; background: rgba(239, 68, 68, 0.03); padding: 0.85rem 1.25rem; border-radius: 10px; cursor: pointer; transition: var(--transition);" id="label-verify-rejected">
                            <input type="radio" name="status" value="Rejected" id="verify-rejected" <?= $currentStatus === 'Rejected' ? 'checked' : '' ?> style="accent-color: var(--danger);">
                            <span style="font-weight: 600; color: var(--danger);">TOLAK (Reject)</span>
                        </label>
                    </div>

                    <div id="reason-codes-section" style="margin-top: 1.25rem; padding: 1rem; border-radius: 12px; border: 1px solid rgba(239, 68, 68, 0.25); background: rgba(239, 68, 68, 0.06);">
                        <label class="form-label" style="font-weight: 700; color: #f87171; margin-bottom: 0.5rem; display: block;">Reason Codes (untuk Reject)</label>
                        <div style="display: grid; grid-template-columns: 1fr; gap: 0.5rem;">
                            <?php foreach (($reasonLabelMap ?? []) as $code => $label) : ?>
                                <label style="display: flex; align-items: center; gap: 0.6rem; padding: 0.55rem 0.75rem; border-radius: 10px; border: 1px solid rgba(239, 68, 68, 0.20); background: rgba(15, 23, 42, 0.35); cursor: pointer;">
                                    <input type="checkbox" name="reason_codes[]" value="<?= esc($code) ?>" <?= in_array($code, $selectedReasonCodes, true) ? 'checked' : '' ?> style="accent-color: var(--danger);">
                                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary);"><?= esc($label) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p style="color: var(--text-secondary); font-size: 0.8rem; margin-top: 0.6rem;">Pilih minimal 1 alasan, atau isi Catatan QC.</p>
                    </div>
                </div>

                <!-- Notes Content -->
                <div class="form-group">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 0.5rem;">
                        <label for="qc_notes" class="form-label" style="font-weight: 600; margin: 0;">Catatan Review Lapangan</label>
                        <select id="qc_notes_template" class="form-control" style="max-width: 320px; font-size: 0.85rem; padding: 0.45rem 0.65rem; border-radius: 10px;">
                            <option value="">Template catatan...</option>
                            <option value="Mohon lengkapi dokumen yang kurang sesuai checklist.">Dokumen kurang</option>
                            <option value="Mohon unggah ulang foto yang blur/gelap agar objek terlihat jelas.">Foto blur/gelap</option>
                            <option value="Mohon perbaiki label/nama berkas agar sesuai standar dan mudah diverifikasi.">Label tidak sesuai</option>
                            <option value="Mohon lengkapi data/foto agar memenuhi kebutuhan verifikasi QC.">Data tidak lengkap</option>
                        </select>
                    </div>
                    <textarea name="qc_notes" id="qc_notes" class="form-control" rows="4" style="resize: vertical; line-height: 1.5;" placeholder="Masukkan temuan verifikasi, koreksi, atau evaluasi foto di lapangan..."><?= esc(old('qc_notes', $survey['qc_notes'])) ?></textarea>
                    <p style="color: var(--text-secondary); font-size: 0.8rem; margin-top: 0.4rem;">Catatan ini akan langsung terlihat oleh Surveyor bersangkutan agar dapat diperbaiki.</p>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; border-top: 1px solid var(--border-color); padding-top: 1.25rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                    Kirim Hasil Verifikasi
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const radApproved = document.getElementById('verify-approved');
            const radRejected = document.getElementById('verify-rejected');
            const lblApproved = document.getElementById('label-verify-approved');
            const lblRejected = document.getElementById('label-verify-rejected');
            const reasonSection = document.getElementById('reason-codes-section');
            const notesTemplate = document.getElementById('qc_notes_template');
            const notesTextarea = document.getElementById('qc_notes');

            function syncReasonVisibility() {
                if (!reasonSection) return;
                reasonSection.style.display = radRejected && radRejected.checked ? 'block' : 'none';
            }

            syncReasonVisibility();

            radApproved.addEventListener('change', function() {
                if (this.checked) {
                    lblApproved.style.borderColor = 'var(--success)';
                    lblRejected.style.borderColor = 'var(--border-color)';
                    syncReasonVisibility();
                }
            });

            radRejected.addEventListener('change', function() {
                if (this.checked) {
                    lblRejected.style.borderColor = 'var(--danger)';
                    lblApproved.style.borderColor = 'var(--border-color)';
                    syncReasonVisibility();
                }
            });

            if (notesTemplate && notesTextarea) {
                notesTemplate.addEventListener('change', function() {
                    const val = this.value;
                    if (!val) return;
                    const current = notesTextarea.value || '';
                    const next = current.trim() ? (current.replace(/\s*$/, '') + "\n\n" + val) : val;
                    notesTextarea.value = next;
                    this.value = '';
                    notesTextarea.focus();
                });
            }
        });
    </script>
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

<style>
    @keyframes pulse {
        0% {
            transform: scale(0.95);
            opacity: 0.5;
        }

        50% {
            transform: scale(1.2);
            opacity: 1;
        }

        100% {
            transform: scale(0.95);
            opacity: 0.5;
        }
    }
</style>

<?= $this->endSection() ?>