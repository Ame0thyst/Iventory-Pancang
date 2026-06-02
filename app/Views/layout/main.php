<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Manajemen Data Survei' ?></title>
    <!-- Google Fonts & Style -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Custom Select2 Styling for Modern UI */
        .select2-container--default .select2-selection--single {
            height: 38px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            font-size: 0.85rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: normal;
        }
    </style>
    <!-- Inline Icons Support using simple SVG -->
</head>

<body>

    <?php
    $session = session();
    $cRole = $session->get('current_role') ?? 'surveyor';
    $cSurveyor = $session->get('current_surveyor') ?? 'Aditya';
    ?>

    <div class="app-layout">
        <!-- Floating Trigger Handle (visible when sidebar collapses) -->
        <div class="sidebar-trigger-handle" id="sidebar-handle" onclick="expandSidebar()" onmouseenter="expandSidebar()">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </div>

        <!-- Sidebar (Left) -->
        <aside class="sidebar" id="app-sidebar">
            <div class="sidebar-brand">
                <a href="<?= base_url('/') ?>" class="sidebar-logo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                    <span>SurvApp</span>
                </a>
            </div>

            <!-- Sidebar Navigation Menu -->
            <nav class="sidebar-menu">
                <a href="<?= base_url('/') ?>" class="sidebar-menu-item <?= url_is('/') ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9"></rect>
                        <rect x="14" y="3" width="7" height="5"></rect>
                        <rect x="14" y="12" width="7" height="9"></rect>
                        <rect x="3" y="16" width="7" height="5"></rect>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <?php if (in_array($cRole, ['qc', 'supervisor'])) : ?>
                    <a href="<?= base_url('overview') ?>" class="sidebar-menu-item <?= url_is('overview*') ? 'active' : '' ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <span>Overview</span>
                    </a>
                    <a href="<?= base_url('projects') ?>" class="sidebar-menu-item <?= url_is('projects*') ? 'active' : '' ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span>Daftar Proyek</span>
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('owners') ?>" class="sidebar-menu-item <?= url_is('owners*') ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span>Pemilik Gambar</span>
                </a>

                <?php if ($cRole === 'surveyor') : ?>
                    <div style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1rem;">
                        <a href="<?= base_url('survey/create') ?>" class="sidebar-menu-item <?= url_is('survey/create*') ? 'active' : '' ?>" style="background: rgba(13, 148, 136, 0.08); border: 1px dashed rgba(13, 148, 136, 0.3); color: var(--accent-secondary);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-secondary);">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            <span>Survei Baru</span>
                        </a>
                    </div>
                <?php endif; ?>
            </nav>

            <!-- Sidebar User Profile (At the bottom) -->
            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="sidebar-user-avatar">
                        <?= strtoupper(substr($session->get('fullname') ?? $cSurveyor, 0, 2)) ?>
                    </div>
                    <div class="sidebar-user-info">
                        <span class="sidebar-user-name" title="<?= esc($session->get('fullname') ?? $cSurveyor) ?>"><?= esc($session->get('fullname') ?? $cSurveyor) ?></span>
                        <span class="sidebar-user-role role-<?= $cRole ?>"><?= esc(strtoupper($cRole)) ?></span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Right Side Main Content Wrapper -->
        <div class="main-wrapper">
            <!-- Topbar / Header -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="mobile-nav-toggle" id="mobile-toggle" onclick="toggleMobileSidebar(event)">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <button type="button" class="mobile-nav-toggle" onclick="toggleSidebar()" style="display: none;" id="desktop-sidebar-toggle">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                            <line x1="9" y1="3" x2="9" y2="21"></line>
                        </svg>
                    </button>
                    <span style="font-size: 0.85rem; font-weight: 700; color: #94a3b8; background: #f1f5f9; border: 1px solid #e2e8f0; padding: 0.25rem 0.6rem; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block;">
                        SurvApp Portal
                    </span>
                </div>

                <div class="topbar-right">
                    <!-- Original working Profile Dropdown -->
                    <div class="profile-dropdown-wrapper" style="position: relative; display: flex; align-items: center;">
                        <div onclick="toggleProfileDropdown()" class="profile-trigger" style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.35rem 0.85rem; border-radius: 20px; background: rgba(0, 0, 0, 0.03); border: 1px solid rgba(0, 0, 0, 0.05); transition: var(--transition);">
                            <div class="avatar-circle" style="width: 28px; height: 28px; border-radius: 50%; background: var(--accent-gradient); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; font-size: 0.8rem; border: 1px solid rgba(255, 255, 255, 0.2);">
                                <?= strtoupper(substr($session->get('fullname') ?? $cSurveyor, 0, 2)) ?>
                            </div>
                            <span style="font-weight: 600; font-size: 0.875rem; color: var(--text-primary); max-width: 100px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?= esc($session->get('fullname') ?? $cSurveyor) ?>
                            </span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-secondary); transition: transform 0.2s;" id="dropdown-chevron">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>

                        <!-- Glassmorphic Dropdown Card -->
                        <div id="profile-dropdown-menu" style="display: none; position: absolute; top: calc(100% + 8px); right: 0; width: 220px; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(0, 0, 0, 0.08); border-radius: 14px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); z-index: 1050; padding: 0.5rem; flex-direction: column; opacity: 0; transition: opacity 0.2s ease;">
                            <div style="padding: 0.75rem; border-bottom: 1px solid rgba(0,0,0,0.05); margin-bottom: 0.5rem;">
                                <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Peran Pengguna</div>
                                <span class="badge" style="background: <?= $cRole === 'qc' ? 'rgba(168, 85, 247, 0.1)' : 'rgba(59, 130, 246, 0.1)' ?>; color: <?= $cRole === 'qc' ? '#8b5cf6' : '#2563eb' ?>; font-size: 0.75rem; font-weight: 700; padding: 0.25rem 0.5rem; border-radius: 6px; display: inline-block;">
                                    <?= strtoupper($cRole) ?>
                                </span>
                            </div>
                            <a href="<?= base_url('account/password') ?>" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; border-radius: 8px; color: var(--text-primary); text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: var(--transition);" onmouseover="this.style.background='rgba(0, 0, 0, 0.04)'" onmouseout="this.style.background='none'">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; color: var(--accent-primary);">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <span>Ubah Password</span>
                            </a>
                            <div style="border-top: 1px solid rgba(0,0,0,0.05); margin: 0.25rem 0;"></div>
                            <a href="<?= base_url('logout') ?>" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; border-radius: 8px; color: #dc2626; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: var(--transition);" onmouseover="this.style.background='rgba(220, 38, 38, 0.05)'" onmouseout="this.style.background='none'">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span>Keluar (Logout)</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Container -->
            <main class="container">
                <!-- Content Block -->
                <?= $this->renderSection('content') ?>
            </main>

            <!-- Status Dock Footer (Ultra-minimal & Space-saving) -->
            <footer class="enterprise-footer">
                <div class="footer-copyright">
                    &copy; <?= date('Y') ?> <strong>SurvApp</strong>. Hak cipta dilindungi undang-undang.
                </div>

                <div class="footer-status-dock">
                    <!-- System Status Pills -->
                    <div class="status-pill operational">
                        <span class="pulse-dot"></span>
                        <span>All Systems Operational</span>
                    </div>

                    <div class="status-pill framework">
                        <span>CI v4.7.3</span>
                    </div>

                    <div class="status-pill">
                        <span>PHP 8.2 Active</span>
                    </div>

                    <?php if (in_array($cRole, ['qc', 'supervisor'], true)) : ?>
                        <div class="status-pill">
                            <span>MySQL Secured</span>
                        </div>

                        <div class="status-pill" style="border-color: rgba(16, 185, 129, 0.25); color: #059669; background: rgba(16, 185, 129, 0.05);">
                            <span>QC Verified</span>
                        </div>
                    <?php endif; ?>
                </div>
            </footer>


        </div> <!-- Close .main-wrapper -->
    </div> <!-- Close .app-layout -->

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Dropdown & Mobile Sidebar scripts -->
    <script>
        $(document).ready(function() {
            // Initialize all select elements with class 'select2'
            $('.select2').select2({
                width: '100%'
            });
        });

        // SweetAlert2 Toast Configuration
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        <?php if (session()->getFlashdata('success')) : ?> Toast.fire({
                icon: 'success',
                title: '<?= session()->getFlashdata('success') ?>'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Toast.fire({
                icon: 'error',
                title: '<?= session()->getFlashdata('error') ?>'
            });
        <?php endif; ?>

        function confirmDelete(event, formElement) {
            event.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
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

        function collapseSidebar() {
            const layout = document.querySelector('.app-layout');
            // Hanya lakukan auto-collapse di desktop (> 1024px)
            if (layout && window.innerWidth > 1024) {
                layout.classList.add('sidebar-hidden');
                try {
                    localStorage.setItem('sidebarHidden', '1');
                } catch (e) {}
            }
        }

        function expandSidebar() {
            const layout = document.querySelector('.app-layout');
            if (layout) {
                layout.classList.remove('sidebar-hidden');
                try {
                    localStorage.setItem('sidebarHidden', '0');
                } catch (e) {}
            }
        }

        function toggleSidebar() {
            const layout = document.querySelector('.app-layout');
            if (!layout) return;
            if (layout.classList.contains('sidebar-hidden')) {
                expandSidebar();
            } else {
                collapseSidebar();
            }
        }

        function toggleMobileSidebar(event) {
            event.stopPropagation();
            const sidebar = document.getElementById('app-sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        }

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

        document.addEventListener('DOMContentLoaded', () => {
            const desktopToggle = document.getElementById('desktop-sidebar-toggle');
            if (desktopToggle) {
                desktopToggle.style.display = window.innerWidth > 1024 ? 'inline-flex' : 'none';
            }

            if (window.innerWidth > 1024) {
                try {
                    const hidden = localStorage.getItem('sidebarHidden');
                    if (hidden === '1') {
                        collapseSidebar();
                    }
                } catch (e) {}
            }
        });

        // Close dropdown and mobile sidebar when clicking outside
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

            const sidebar = document.getElementById('app-sidebar');
            const mobileToggle = document.getElementById('mobile-toggle');
            if (sidebar && sidebar.classList.contains('show') && !sidebar.contains(event.target) && mobileToggle && !mobileToggle.contains(event.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>

</body>

</html>