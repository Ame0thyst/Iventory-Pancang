<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    .gateway-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 1.5rem 0;
    }

    .gateway-header {
        text-align: center;
        margin-bottom: 3.5rem;
        animation: fadeInDown 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .gateway-badge {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(14, 165, 233, 0.1) 100%);
        border: 1px solid rgba(37, 99, 235, 0.25);
        color: var(--accent-primary);
        padding: 0.4rem 1rem;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 1rem;
    }

    .gateway-title {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #0f172a 30%, #2563eb 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.03em;
        margin-bottom: 0.5rem;
    }

    .gateway-subtitle {
        color: var(--text-secondary);
        font-size: 1.05rem;
        max-width: 600px;
        margin: 0 auto;
    }

    .gateway-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .gateway-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 24px;
        padding: 2.5rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 420px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.04),
                    0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .gateway-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        transition: all 0.4s ease;
    }

    /* Card Themes */
    .card-lapangan::before { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
    .card-pancang::before { background: linear-gradient(90deg, #8b5cf6, #a855f7); }
    .card-leica::before { background: linear-gradient(90deg, #0ea5e9, #14b8a6); }

    .gateway-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08),
                    0 15px 25px -10px rgba(99, 102, 241, 0.05);
        background: #ffffff;
    }

    .card-lapangan:hover { border-color: rgba(59, 130, 246, 0.3); }
    .card-pancang:hover { border-color: rgba(139, 92, 246, 0.3); }
    .card-leica:hover { border-color: rgba(14, 165, 233, 0.3); }

    .card-icon-wrapper {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.75rem;
        transition: var(--transition);
    }

    .card-lapangan .card-icon-wrapper {
        background: rgba(59, 130, 246, 0.08);
        color: #3b82f6;
    }
    .card-pancang .card-icon-wrapper {
        background: rgba(139, 92, 246, 0.08);
        color: #8b5cf6;
    }
    .card-leica .card-icon-wrapper {
        background: rgba(14, 165, 233, 0.08);
        color: #0ea5e9;
    }

    .gateway-card:hover .card-icon-wrapper {
        transform: scale(1.1) rotate(2deg);
    }

    .card-lapangan:hover .card-icon-wrapper { background: #3b82f6; color: white; }
    .card-pancang:hover .card-icon-wrapper { background: #8b5cf6; color: white; }
    .card-leica:hover .card-icon-wrapper { background: #0ea5e9; color: white; }

    .card-title-text {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
        letter-spacing: -0.01em;
    }

    .card-desc {
        color: var(--text-secondary);
        font-size: 0.925rem;
        line-height: 1.6;
        margin-bottom: 2rem;
    }

    .gateway-btn {
        width: 100%;
        padding: 0.85rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        text-align: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-lapangan {
        background: rgba(59, 130, 246, 0.06);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.15);
    }
    .btn-lapangan:hover {
        background: #3b82f6;
        color: white;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .btn-pancang {
        background: rgba(139, 92, 246, 0.06);
        color: #8b5cf6;
        border: 1px solid rgba(139, 92, 246, 0.15);
    }
    .btn-pancang:hover {
        background: #8b5cf6;
        color: white;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .btn-leica {
        background: rgba(14, 165, 233, 0.06);
        color: #0ea5e9;
        border: 1px solid rgba(14, 165, 233, 0.15);
    }
    .btn-leica:hover {
        background: #0ea5e9;
        color: white;
        box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 992px) {
        .gateway-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .gateway-card {
            min-height: auto;
        }
    }
</style>

<div class="gateway-container">
    <!-- Header -->
    <div class="gateway-header">
        <span class="gateway-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            Modul Surveyor Aktif
        </span>
        <h1 class="gateway-title">Pilih Menu Input Survei</h1>
        <p class="gateway-subtitle">Silakan tentukan tipe berkas atau laporan lapangan yang ingin Anda masukkan ke dalam database proyek</p>
    </div>

    <!-- Cards Grid -->
    <div class="gateway-grid">
        <!-- Card 1: Survey Lapangan -->
        <div class="gateway-card card-lapangan">
            <div>
                <div class="card-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                        <polyline points="2 17 12 22 22 17"></polyline>
                        <polyline points="2 12 12 17 22 12"></polyline>
                    </svg>
                </div>
                <h3 class="card-title-text">Survey Lapangan</h3>
                <p class="card-desc">Unggah dokumentasi foto lapangan konvensional terverifikasi yang dikelompokkan secara rapi berdasarkan nama pemilik lahan di lokasi proyek.</p>
            </div>
            
            <a href="<?= base_url('survey/create/lapangan') ?>" class="gateway-btn btn-lapangan">
                <span>Input Survey Lapangan</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>

        <!-- Card 2: Input Pancang -->
        <div class="gateway-card card-pancang">
            <div>
                <div class="card-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="9" y1="3" x2="9" y2="21"></line>
                        <line x1="15" y1="3" x2="15" y2="21"></line>
                        <line x1="3" y1="9" x2="21" y2="9"></line>
                        <line x1="3" y1="15" x2="21" y2="15"></line>
                    </svg>
                </div>
                <h3 class="card-title-text">Input Pancang</h3>
                <p class="card-desc">Unggah berkas teknis pemancangan seperti Pile Driving Record (PDR), gambar denah pancang, sertifikasi hammer, serta pengujian PDA Test.</p>
            </div>

            <a href="<?= base_url('survey/create/pancang') ?>" class="gateway-btn btn-pancang">
                <span>Input Data Pancang</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>

        <!-- Card 3: Input Data Leica -->
        <div class="gateway-card card-leica">
            <div>
                <div class="card-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <circle cx="12" cy="12" r="3"></circle>
                        <line x1="12" y1="1" x2="12" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="23"></line>
                        <line x1="1" y1="12" x2="3" y2="12"></line>
                        <line x1="21" y1="12" x2="23" y2="12"></line>
                    </svg>
                </div>
                <h3 class="card-title-text">Input Data Leica</h3>
                <p class="card-desc">Unggah file mentah koordinat leica (.gsi, .csv), lembar hasil stake-out lapangan, sertifikat kalibrasi alat survey, serta foto setup instrumen.</p>
            </div>

            <a href="<?= base_url('survey/create/leica') ?>" class="gateway-btn btn-leica">
                <span>Input Data Leica</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
