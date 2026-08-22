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

<?php
$isFieldSurvey = !isset($survey['type']) || $survey['type'] === 'lapangan';
$badgeText = $isFieldSurvey ? 'Gambar' : 'Berkas';
?>
<?php if (empty($groupedImages)) : ?>
    <div class="empty-state">
        <div class="empty-icon">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <h3 class="card-title">Tidak Ada <?= esc($badgeText) ?></h3>
        <p class="empty-text">Belum ada <?= strtolower($badgeText) ?> survei yang diunggah untuk proyek ini.</p>
    </div>
<?php else : ?>
    <!-- Looping Kelompok Gambar Berdasarkan Pemilik -->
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
    <style>
        .qc-eval-panel {
            margin-top: 3.25rem;
            padding: 0;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 18px 45px rgba(2, 6, 23, 0.08);
            overflow: hidden;
        }

        .qc-eval-accent {
            height: 6px;
            background: linear-gradient(90deg, rgba(13, 148, 136, 1) 0%, rgba(16, 185, 129, 1) 35%, rgba(59, 130, 246, 1) 70%, rgba(168, 85, 247, 1) 100%);
        }

        .qc-eval-header {
            padding: 1.25rem 1.35rem 0.9rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        }

        .qc-eval-title {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: 0.01em;
        }

        .qc-eval-title-icon {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-primary);
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.14), rgba(16, 185, 129, 0.10));
            border: 1px solid rgba(13, 148, 136, 0.18);
        }

        .qc-eval-subtitle {
            margin-top: 0.35rem;
            color: var(--text-secondary);
            font-size: 0.85rem;
            line-height: 1.4;
        }

        .qc-eval-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.65rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: rgba(248, 250, 252, 0.9);
            color: var(--text-secondary);
            white-space: nowrap;
        }

        .qc-eval-body {
            padding: 1.25rem 1.35rem 1.35rem;
        }

        .qc-eval-grid {
            display: grid;
            grid-template-columns: 1.05fr 1.95fr;
            gap: 1.4rem;
            align-items: start;
        }

        @media (max-width: 980px) {
            .qc-eval-grid {
                grid-template-columns: 1fr;
            }
        }

        .qc-eval-choice-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
            margin-top: 0.6rem;
        }

        .qc-eval-choice {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.95rem 1rem;
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            background: rgba(248, 250, 252, 0.8);
            cursor: pointer;
            transition: var(--transition);
            user-select: none;
        }

        .qc-eval-choice:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 25px rgba(2, 6, 23, 0.06);
        }

        .qc-eval-choice.is-active {
            border-width: 2px;
            background: #ffffff;
            box-shadow: 0 18px 35px rgba(2, 6, 23, 0.08);
        }

        .qc-eval-choice-main {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }

        .qc-eval-choice-icon {
            width: 38px;
            height: 38px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: rgba(255, 255, 255, 0.9);
            flex-shrink: 0;
        }

        .qc-eval-choice-title {
            font-weight: 900;
            font-size: 0.9rem;
            letter-spacing: 0.02em;
        }

        .qc-eval-choice-hint {
            font-size: 0.78rem;
            color: var(--text-secondary);
            margin-top: 0.1rem;
            line-height: 1.35;
        }

        .qc-eval-choice--approved.is-active {
            border-color: rgba(22, 163, 74, 0.55);
        }

        .qc-eval-choice--approved .qc-eval-choice-icon {
            color: var(--success);
            background: rgba(22, 163, 74, 0.08);
            border-color: rgba(22, 163, 74, 0.20);
        }

        .qc-eval-choice--rejected.is-active {
            border-color: rgba(220, 38, 38, 0.55);
        }

        .qc-eval-choice--rejected .qc-eval-choice-icon {
            color: var(--danger);
            background: rgba(220, 38, 38, 0.08);
            border-color: rgba(220, 38, 38, 0.18);
        }

        .qc-eval-choice input {
            transform: scale(1.05);
            accent-color: var(--accent-primary);
        }

        .qc-eval-reasons {
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 16px;
            border: 1px solid rgba(220, 38, 38, 0.14);
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.06), rgba(248, 250, 252, 0.7));
        }

        .qc-eval-reason-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.6rem;
        }

        @media (max-width: 520px) {
            .qc-eval-reason-grid {
                grid-template-columns: 1fr;
            }
        }

        .qc-reason-chip {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.65rem 0.75rem;
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.10);
            background: rgba(255, 255, 255, 0.9);
            cursor: pointer;
            transition: var(--transition);
        }

        .qc-reason-chip:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 22px rgba(2, 6, 23, 0.06);
        }

        .qc-reason-chip input {
            margin-top: 0.12rem;
            accent-color: var(--danger);
        }

        .qc-eval-notes-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 0.55rem;
        }

        .qc-eval-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            border-top: 1px solid rgba(15, 23, 42, 0.06);
            padding-top: 1rem;
            margin-top: 1.25rem;
        }

        @media (max-width: 640px) {
            .qc-eval-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .qc-eval-footer .btn {
                width: 100%;
            }
        }
    </style>

    <div class="card qc-eval-panel">
        <div class="qc-eval-accent"></div>

        <div class="qc-eval-header">
            <div>
                <h3 class="qc-eval-title">
                    <span class="qc-eval-title-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </span>
                    <?= $currentRole === 'supervisor' ? 'Panel Evaluasi & Override Supervisor' : 'Panel Evaluasi & Verifikasi QC' ?>
                </h3>
                <div class="qc-eval-subtitle">Tentukan hasil verifikasi dan tuliskan catatan yang jelas agar surveyor bisa memperbaiki dengan cepat.</div>
            </div>
            <div class="qc-eval-status-pill">
                <span style="width: 7px; height: 7px; border-radius: 999px; background: <?= $statusColor ?>;"></span>
                <?= esc($survey['status'] ?? '') ?>
            </div>
        </div>

        <?php
        $currentStatus = old('status', $survey['status']);
        $oldReasonCodes = old('reason_codes');
        $selectedReasonCodes = is_array($oldReasonCodes) ? $oldReasonCodes : ($storedReasonCodes ?? []);
        ?>

        <div class="qc-eval-body">
            <form action="<?= base_url('survey/verify/' . $survey['id']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="qc-eval-grid">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label" style="font-weight: 800;">Status Keputusan *</label>

                        <div class="qc-eval-choice-list">
                            <label class="qc-eval-choice qc-eval-choice--approved <?= $currentStatus === 'Approved' ? 'is-active' : '' ?>" id="label-verify-approved">
                                <span class="qc-eval-choice-main">
                                    <span class="qc-eval-choice-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5"></path>
                                        </svg>
                                    </span>
                                    <span style="min-width: 0;">
                                        <div class="qc-eval-choice-title" style="color: var(--success);">SETUJUI</div>
                                        <div class="qc-eval-choice-hint">Data siap dilanjutkan, tidak perlu perbaikan.</div>
                                    </span>
                                </span>
                                <input type="radio" name="status" value="Approved" id="verify-approved" <?= $currentStatus === 'Approved' ? 'checked' : '' ?> required>
                            </label>

                            <label class="qc-eval-choice qc-eval-choice--rejected <?= $currentStatus === 'Rejected' ? 'is-active' : '' ?>" id="label-verify-rejected">
                                <span class="qc-eval-choice-main">
                                    <span class="qc-eval-choice-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18 6 6 18"></path>
                                            <path d="M6 6l12 12"></path>
                                        </svg>
                                    </span>
                                    <span style="min-width: 0;">
                                        <div class="qc-eval-choice-title" style="color: var(--danger);">TOLAK</div>
                                        <div class="qc-eval-choice-hint">Ada temuan, perlu koreksi sebelum bisa di-approve.</div>
                                    </span>
                                </span>
                                <input type="radio" name="status" value="Rejected" id="verify-rejected" <?= $currentStatus === 'Rejected' ? 'checked' : '' ?>>
                            </label>
                        </div>

                        <div id="reason-codes-section" class="qc-eval-reasons">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 0.75rem;">
                                <div style="font-weight: 900; color: var(--danger); display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 9v4"></path>
                                        <path d="M12 17h.01"></path>
                                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"></path>
                                    </svg>
                                    Reason Codes
                                </div>
                                <div style="font-size: 0.78rem; color: var(--text-secondary);">Wajib untuk Reject (minimal 1) atau tulis catatan.</div>
                            </div>

                            <div class="qc-eval-reason-grid">
                                <?php foreach (($reasonLabelMap ?? []) as $code => $label) : ?>
                                    <label class="qc-reason-chip">
                                        <input type="checkbox" name="reason_codes[]" value="<?= esc($code) ?>" <?= in_array($code, $selectedReasonCodes, true) ? 'checked' : '' ?>>
                                        <span style="font-size: 0.85rem; font-weight: 700; color: var(--text-primary); line-height: 1.35;"><?= esc($label) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin: 0;">
                        <div class="qc-eval-notes-header">
                            <label for="qc_notes" class="form-label" style="font-weight: 800; margin: 0;">Catatan Evaluasi</label>
                            <select id="qc_notes_template" class="form-control" style="max-width: 340px; font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 12px;">
                                <option value="">Template catatan...</option>
                                <option value="Mohon lengkapi dokumen yang kurang sesuai checklist.">Dokumen kurang</option>
                                <option value="Mohon unggah ulang foto yang blur/gelap agar objek terlihat jelas.">Foto blur/gelap</option>
                                <option value="Mohon perbaiki label/nama berkas agar sesuai standar dan mudah diverifikasi.">Label tidak sesuai</option>
                                <option value="Mohon lengkapi data/foto agar memenuhi kebutuhan verifikasi QC.">Data tidak lengkap</option>
                            </select>
                        </div>

                        <textarea name="qc_notes" id="qc_notes" class="form-control" rows="5" style="resize: vertical; line-height: 1.55; border-radius: 14px;" placeholder="Tulis temuan verifikasi, koreksi, atau arahan perbaikan yang spesifik..."><?= esc(old('qc_notes', $survey['qc_notes'])) ?></textarea>
                        <div style="display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-top: 0.5rem;">
                            <div style="color: var(--text-secondary); font-size: 0.8rem;">Catatan ini akan terlihat oleh Surveyor.</div>
                            <div style="color: var(--text-secondary); font-size: 0.8rem;">Tips: sebutkan file/label yang bermasalah.</div>
                        </div>
                    </div>
                </div>

                <div class="qc-eval-footer">
                    <div style="font-size: 0.82rem; color: var(--text-secondary); display: inline-flex; align-items: center; gap: 0.45rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 16v-4"></path>
                            <path d="M12 8h.01"></path>
                        </svg>
                        Pastikan status sesuai temuan dan catatan cukup jelas.
                    </div>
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
                    lblApproved.classList.add('is-active');
                    lblRejected.classList.remove('is-active');
                    syncReasonVisibility();
                }
            });

            radRejected.addEventListener('change', function() {
                if (this.checked) {
                    lblRejected.classList.add('is-active');
                    lblApproved.classList.remove('is-active');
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
