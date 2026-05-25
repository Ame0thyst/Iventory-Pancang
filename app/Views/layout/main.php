<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Manajemen Data Survei' ?></title>
    <!-- Google Fonts & Style -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <!-- Inline Icons Support using simple SVG -->
</head>
<body>

    <!-- Header / Navbar -->
    <header>
        <div class="container navbar">
            <a href="<?= base_url('/') ?>" class="logo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
                <span>SurvApp</span>
            </a>
            
            <?php 
                $session = session();
                $cRole = $session->get('current_role') ?? 'surveyor';
                $cSurveyor = $session->get('current_surveyor') ?? 'Aditya';
            ?>
            <ul class="nav-links">
                <li>
                    <a href="<?= base_url('/') ?>" class="<?= url_is('/') ? 'active' : '' ?>">Dashboard</a>
                </li>
                <?php if ($cRole === 'qc') : ?>
                <li>
                    <a href="<?= base_url('projects') ?>" class="<?= url_is('projects*') ? 'active' : '' ?>">Daftar Proyek</a>
                </li>
                <?php endif; ?>
                <li>
                    <a href="<?= base_url('owners') ?>" class="<?= url_is('owners*') ? 'active' : '' ?>">Pemilik Gambar</a>
                </li>
                <li>
                    <a href="<?= base_url('survey/create') ?>" class="btn btn-primary btn-sm" style="color: white; margin-left: 0.5rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Survei Baru
                    </a>
                </li>
                <li class="profile-dropdown-wrapper" style="position: relative; display: flex; align-items: center; margin-left: 0.5rem;">
                    <div onclick="toggleProfileDropdown()" class="profile-trigger" style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.25rem 0.75rem; border-radius: 20px; background: rgba(0, 0, 0, 0.03); border: 1px solid rgba(0, 0, 0, 0.06); transition: var(--transition);">
                        <div class="avatar-circle" style="width: 32px; height: 32px; border-radius: 50%; background: var(--accent-gradient); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; font-size: 0.85rem; border: 1.5px solid rgba(255, 255, 255, 0.2);">
                            <?= strtoupper(substr($session->get('fullname') ?? $cSurveyor, 0, 2)) ?>
                        </div>
                        <span style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary); max-width: 100px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <?= esc($session->get('fullname') ?? $cSurveyor) ?>
                        </span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-secondary); transition: transform 0.2s;" id="dropdown-chevron">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                    
                    <!-- Glassmorphic Dropdown Card -->
                    <div id="profile-dropdown-menu" style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 220px; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(0, 0, 0, 0.08); border-radius: 14px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); z-index: 150; padding: 0.5rem; flex-direction: column; opacity: 0; transition: opacity 0.2s ease;">
                        <div style="padding: 0.75rem; border-bottom: 1px solid rgba(0,0,0,0.05); margin-bottom: 0.5rem;">
                            <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Peran Pengguna</div>
                            <span class="badge" style="background: <?= $cRole === 'qc' ? 'rgba(168, 85, 247, 0.1)' : 'rgba(59, 130, 246, 0.1)' ?>; color: <?= $cRole === 'qc' ? '#8b5cf6' : '#2563eb' ?>; font-size: 0.75rem; font-weight: 700; padding: 0.25rem 0.5rem; border-radius: 6px; display: inline-block;">
                                <?= strtoupper($cRole) ?>
                            </span>
                        </div>
                        <a href="<?= base_url('logout') ?>" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; border-radius: 8px; color: #dc2626; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: var(--transition);" onmouseover="this.style.background='rgba(220, 38, 38, 0.05)'" onmouseout="this.style.background='none'">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span>Keluar (Logout)</span>
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </header>

    <!-- Main Container -->
    <main class="container">
        <!-- Flash Message Success -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- Flash Message Error -->
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Content Block -->
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-top: 2px solid transparent; border-image: linear-gradient(90deg, #2563eb, #c084fc, #0ea5e9) 1; padding: 3rem 0 1.5rem 0; color: #94a3b8; font-size: 0.9rem; margin-top: auto; position: relative; overflow: hidden; box-shadow: 0 -10px 30px rgba(0,0,0,0.2);">
        <!-- Subtle Background Glow -->
        <div style="position: absolute; top: -50px; left: 50%; transform: translateX(-50%); width: 250px; height: 50px; background: radial-gradient(circle, rgba(168, 85, 247, 0.15) 0%, transparent 70%); pointer-events: none;"></div>
        
        <div class="container">
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 2rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 2rem; margin-bottom: 1.5rem; text-align: left;">
                <!-- Kolom 1: Brand & Pulsing Indicator -->
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <a href="<?= base_url('/') ?>" class="logo" style="text-decoration: none; font-size: 1.6rem; font-weight: 800; background: linear-gradient(135deg, #3b82f6 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; display: flex; align-items: center; gap: 0.5rem; width: fit-content;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="url(#footer-grad)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 0 8px rgba(168,85,247,0.4));">
                            <defs>
                                <linearGradient id="footer-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#3b82f6" />
                                    <stop offset="100%" stop-color="#a855f7" />
                                </linearGradient>
                            </defs>
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                        <span>SurvApp <span style="font-size: 0.65rem; font-weight: 900; background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168,85,247,0.3); padding: 0.1rem 0.4rem; border-radius: 6px; letter-spacing: 0.05em; vertical-align: middle;">V2.5 PRO</span></span>
                    </a>
                    <p style="color: #64748b; line-height: 1.5; font-size: 0.85rem; max-width: 450px;">
                        Platform terintegrasi pengolahan survei industri, pemantauan kontrol kualitas (QC) gambar, dan pelacakan berbasis rentang waktu dinamis.
                    </p>
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.25rem;">
                        <span style="display: inline-block; width: 8px; height: 8px; background: #10b981; border-radius: 50%; box-shadow: 0 0 10px #10b981; animation: footerPulse 2s infinite;"></span>
                        <span style="font-size: 0.75rem; font-weight: 700; color: #10b981; letter-spacing: 0.05em; text-transform: uppercase;">Semua Sistem Operasional</span>
                    </div>
                </div>

                <!-- Kolom 2: Tautan Cepat / Info Sistem -->
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <h4 style="font-size: 0.85rem; font-weight: 700; color: #f1f5f9; text-transform: uppercase; letter-spacing: 0.05em;">Info Engine</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.8rem; color: #64748b; padding: 0; margin: 0;">
                        <li><span style="color: #94a3b8; font-weight: 600;">Framework:</span> CodeIgniter v4.7.3</li>
                        <li><span style="color: #94a3b8; font-weight: 600;">Engine:</span> PHP 8.2 Active</li>
                        <li><span style="color: #94a3b8; font-weight: 600;">Database:</span> MySQL Secured</li>
                        <li><span style="color: #94a3b8; font-weight: 600;">Audit Log:</span> Enabled & Active</li>
                    </ul>
                </div>

                <!-- Kolom 3: Sertifikasi Kualitas -->
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <h4 style="font-size: 0.85rem; font-weight: 700; color: #f1f5f9; text-transform: uppercase; letter-spacing: 0.05em;">Kualitas & Sertifikasi</h4>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <span class="badge" style="background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.25); font-size: 0.75rem; font-weight: 700; padding: 0.3rem 0.6rem; border-radius: 6px; width: fit-content; text-transform: uppercase; letter-spacing: 0.05em; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            QC Verified
                        </span>
                        <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25); font-size: 0.75rem; font-weight: 700; padding: 0.3rem 0.6rem; border-radius: 6px; width: fit-content; text-transform: uppercase; letter-spacing: 0.05em; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                            Secure Encryption
                        </span>
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah: Copyright Sleek -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; color: #64748b; font-size: 0.8rem;">
                <p>&copy; <?= date('Y') ?> <strong style="color: #cbd5e1;">SurvApp</strong>. Hak cipta dilindungi undang-undang. Dirancang secara presisi oleh <span style="background: linear-gradient(90deg, #60a5fa, #c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 700;">Antigravity AI Assistant</span>.</p>
                <div style="display: flex; gap: 1rem;">
                    <span style="color: #475569; font-weight: 700;">SKIDI HURA-HURA &bull; BOMBARTIS VIBES ONLY</span>
                </div>
            </div>
        </div>

        <style>
        @keyframes footerPulse {
            0% { transform: scale(0.95); opacity: 0.6; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            50% { transform: scale(1.1); opacity: 1; box-shadow: 0 0 10px 4px rgba(16, 185, 129, 0.2); }
            100% { transform: scale(0.95); opacity: 0.6; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
        }
        @media(max-width: 768px) {
            footer div.container div {
                grid-template-columns: 1fr !important;
            }
        }
        </style>
    </footer>

    <!-- Dropdown script -->
    <script>
    function toggleProfileDropdown() {
        const menu = document.getElementById('profile-dropdown-menu');
        const chevron = document.getElementById('dropdown-chevron');
        const isHidden = menu.style.display === 'none';
        
        if (isHidden) {
            menu.style.display = 'flex';
            setTimeout(() => {
                menu.style.opacity = '1';
                chevron.style.transform = 'rotate(180deg)';
            }, 10);
        } else {
            menu.style.opacity = '0';
            chevron.style.transform = 'rotate(0deg)';
            setTimeout(() => {
                menu.style.display = 'none';
            }, 200);
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const wrapper = document.querySelector('.profile-dropdown-wrapper');
        const menu = document.getElementById('profile-dropdown-menu');
        const chevron = document.getElementById('dropdown-chevron');
        if (wrapper && !wrapper.contains(event.target)) {
            if (menu && menu.style.display === 'flex') {
                menu.style.opacity = '0';
                chevron.style.transform = 'rotate(0deg)';
                setTimeout(() => {
                    menu.style.display = 'none';
                }, 200);
            }
        }
    });
    </script>

</body>
</html>
