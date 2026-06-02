<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$errors = isset($errors) && is_array($errors) ? $errors : [];
?>

<style>
    .pw-page {
        position: relative;
        max-width: 760px;
        margin: 0 auto;
    }

    .pw-stage {
        position: relative;
        isolation: isolate;
        padding: 1.25rem 0;
    }

    .pw-orb {
        position: absolute;
        border-radius: 999px;
        filter: blur(42px);
        opacity: 0.7;
        z-index: -2;
        animation: pwFloat 10s ease-in-out infinite alternate;
        pointer-events: none;
    }

    .pw-orb.orb-1 {
        width: 220px;
        height: 220px;
        top: -40px;
        left: -60px;
        background: rgba(59, 130, 246, 0.22);
    }

    .pw-orb.orb-2 {
        width: 260px;
        height: 260px;
        bottom: -60px;
        right: -70px;
        background: rgba(168, 85, 247, 0.22);
        animation-delay: -3s;
    }

    .pw-orb.orb-3 {
        width: 180px;
        height: 180px;
        top: 45%;
        left: 55%;
        background: rgba(34, 211, 238, 0.16);
        animation-delay: -6s;
    }

    .pw-backplate {
        position: absolute;
        inset: -14px;
        border-radius: 20px;
        background:
            radial-gradient(circle at 20% 20%, rgba(34, 211, 238, 0.10), transparent 45%),
            radial-gradient(circle at 80% 30%, rgba(59, 130, 246, 0.10), transparent 45%),
            radial-gradient(circle at 60% 90%, rgba(168, 85, 247, 0.10), transparent 50%),
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: auto, auto, auto, 46px 46px, 46px 46px;
        mask-image: radial-gradient(circle, black 30%, transparent 74%);
        opacity: 0.75;
        z-index: -3;
        animation: pwGrid 16s linear infinite;
        pointer-events: none;
    }

    .pw-card {
        position: relative;
        overflow: hidden;
        max-width: 560px;
        margin: 0 auto;
        border-radius: 18px;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.18);
        animation: pwEnter 0.6s ease both;
    }

    .pw-card::before {
        content: "";
        position: absolute;
        inset: -2px;
        background: conic-gradient(from 180deg,
                transparent,
                rgba(34, 211, 238, 0.55),
                rgba(59, 130, 246, 0.45),
                rgba(168, 85, 247, 0.45),
                transparent);
        animation: pwSpin 8s linear infinite;
        z-index: 0;
    }

    .pw-card::after {
        content: "";
        position: absolute;
        inset: 1px;
        border-radius: 17px;
        background: var(--bg-card);
        z-index: 1;
    }

    .pw-card-body {
        position: relative;
        z-index: 2;
        padding: 1.25rem 1.25rem 1.05rem;
    }

    .pw-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding-bottom: 0.9rem;
        margin-bottom: 1.1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .pw-title {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0;
    }

    .pw-subtitle {
        margin: 0.25rem 0 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .pw-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.7rem;
        border-radius: 12px;
        border: 1px solid rgba(34, 211, 238, 0.18);
        background: rgba(34, 211, 238, 0.06);
        color: var(--text-primary);
        font-weight: 700;
        font-size: 0.8rem;
        white-space: nowrap;
    }

    .pw-field {
        margin-bottom: 1rem;
    }

    .pw-field .form-control {
        transition: box-shadow 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }

    .pw-field .form-control:focus {
        box-shadow: 0 0 0 4px rgba(34, 211, 238, 0.10);
        border-color: rgba(34, 211, 238, 0.45);
        transform: translateY(-1px);
    }

    .pw-eye-btn {
        transition: transform 0.15s ease, color 0.15s ease, background 0.15s ease;
        border-radius: 10px;
    }

    .pw-eye-btn:hover {
        background: rgba(255, 255, 255, 0.04);
        color: var(--text-primary);
        transform: translateY(-1px);
    }

    .pw-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        border-top: 1px solid var(--border-color);
        padding-top: 1.1rem;
        margin-top: 0.75rem;
        flex-wrap: wrap;
    }

    .pw-actions .btn {
        border-radius: 12px;
    }

    @keyframes pwEnter {
        from {
            opacity: 0;
            transform: translateY(10px) scale(0.99);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes pwSpin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes pwGrid {
        from {
            background-position: 0 0, 0 0, 0 0, 0 0, 0 0;
        }

        to {
            background-position: 0 0, 0 0, 0 0, 92px 92px, 92px 92px;
        }
    }

    @keyframes pwFloat {
        from {
            transform: translate3d(0, 0, 0) scale(1);
        }

        to {
            transform: translate3d(36px, -24px, 0) scale(1.08);
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .pw-orb,
        .pw-backplate,
        .pw-card,
        .pw-card::before {
            animation: none !important;
        }
    }
</style>

<div class="pw-page">
    <div class="pw-stage">
        <div class="pw-backplate"></div>
        <div class="pw-orb orb-1"></div>
        <div class="pw-orb orb-2"></div>
        <div class="pw-orb orb-3"></div>

        <div class="pw-card">
            <div class="pw-card-body">
                <div class="pw-card-head">
                    <div>
                        <h1 class="pw-title">Ubah Password</h1>
                        <p class="pw-subtitle">Perbarui password akun Anda sendiri.</p>
                    </div>
                    <div class="pw-chip">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <span>Keamanan Akun</span>
                    </div>
                </div>

                <form action="<?= base_url('account/password') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="form-group pw-field">
                        <label for="current_password" class="form-label">Password Saat Ini *</label>
                        <div style="position: relative;">
                            <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password" required style="padding-right: 42px;">
                            <button type="button" class="pw-eye-btn" aria-label="Tampilkan/Sembunyikan password saat ini" onclick="togglePw('current_password', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--text-secondary); padding: 6px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" data-eye="on">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" data-eye="off" style="display: none;">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.8 21.8 0 0 1 5.06-6.94"></path>
                                    <path d="M1 1l22 22"></path>
                                    <path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.8 21.8 0 0 1-3.17 4.48"></path>
                                    <path d="M14.12 14.12a3 3 0 0 1-4.24-4.24"></path>
                                </svg>
                            </button>
                        </div>
                        <?php if (isset($errors['current_password'])) : ?>
                            <div style="color: var(--danger); font-size: 0.85rem; margin-top: 0.35rem;"><?= esc($errors['current_password']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group pw-field">
                        <label for="new_password" class="form-label">Password Baru *</label>
                        <div style="position: relative;">
                            <input type="password" id="new_password" name="new_password" class="form-control" autocomplete="new-password" required style="padding-right: 42px;">
                            <button type="button" class="pw-eye-btn" aria-label="Tampilkan/Sembunyikan password baru" onclick="togglePw('new_password', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--text-secondary); padding: 6px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" data-eye="on">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" data-eye="off" style="display: none;">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.8 21.8 0 0 1 5.06-6.94"></path>
                                    <path d="M1 1l22 22"></path>
                                    <path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.8 21.8 0 0 1-3.17 4.48"></path>
                                    <path d="M14.12 14.12a3 3 0 0 1-4.24-4.24"></path>
                                </svg>
                            </button>
                        </div>
                        <div style="color: var(--text-secondary); font-size: 0.8rem; margin-top: 0.35rem;">Minimal 6 karakter.</div>
                        <?php if (isset($errors['new_password'])) : ?>
                            <div style="color: var(--danger); font-size: 0.85rem; margin-top: 0.35rem;"><?= esc($errors['new_password']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group pw-field">
                        <label for="confirm_password" class="form-label">Konfirmasi Password Baru *</label>
                        <div style="position: relative;">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" autocomplete="new-password" required style="padding-right: 42px;">
                            <button type="button" class="pw-eye-btn" aria-label="Tampilkan/Sembunyikan konfirmasi password" onclick="togglePw('confirm_password', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--text-secondary); padding: 6px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" data-eye="on">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" data-eye="off" style="display: none;">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.8 21.8 0 0 1 5.06-6.94"></path>
                                    <path d="M1 1l22 22"></path>
                                    <path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.8 21.8 0 0 1-3.17 4.48"></path>
                                    <path d="M14.12 14.12a3 3 0 0 1-4.24-4.24"></path>
                                </svg>
                            </button>
                        </div>
                        <?php if (isset($errors['confirm_password'])) : ?>
                            <div style="color: var(--danger); font-size: 0.85rem; margin-top: 0.35rem;"><?= esc($errors['confirm_password']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="pw-actions">
                        <a href="<?= base_url('/') ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePw(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';

        if (btn) {
            const eyeOn = btn.querySelector('[data-eye="on"]');
            const eyeOff = btn.querySelector('[data-eye="off"]');
            if (eyeOn && eyeOff) {
                eyeOn.style.display = isPassword ? 'none' : 'inline';
                eyeOff.style.display = isPassword ? 'inline' : 'none';
            }
        }
    }
</script>

<?= $this->endSection() ?>