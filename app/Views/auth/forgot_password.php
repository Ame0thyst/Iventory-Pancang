<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SurvApp Premium</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-main: #050816;
            --bg-card: rgba(10, 18, 40, 0.78);
            --blue: #3b82f6;
            --cyan: #22d3ee;
            --purple: #8b5cf6;
            --pink: #ec4899;
            --green: #22c55e;
            --red: #ef4444;
            --white: #f8fafc;
            --muted: #94a3b8;
            --border: rgba(255, 255, 255, 0.14);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.28), transparent 28%),
                radial-gradient(circle at 85% 80%, rgba(236, 72, 153, 0.24), transparent 30%),
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.16), transparent 32%),
                linear-gradient(135deg, #020617 0%, #08111f 45%, #030712 100%);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
            padding: 24px;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(circle at 10% 10%, rgba(34, 211, 238, 0.06) 0, rgba(34, 211, 238, 0.0) 55%),
                radial-gradient(circle at 90% 70%, rgba(236, 72, 153, 0.06) 0, rgba(236, 72, 153, 0.0) 58%),
                radial-gradient(circle at 50% 90%, rgba(139, 92, 246, 0.05) 0, rgba(139, 92, 246, 0.0) 60%),
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: auto, auto, auto, 48px 48px, 48px 48px;
            mask-image: radial-gradient(circle, black 36%, transparent 78%);
            pointer-events: none;
            animation: gridMove 18s linear infinite;
        }

        body::after {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(120deg,
                    transparent 0%,
                    rgba(34, 211, 238, 0.08) 48%,
                    rgba(255, 255, 255, 0.14) 50%,
                    rgba(34, 211, 238, 0.08) 52%,
                    transparent 100%);
            transform: translateX(-120%);
            animation: scanLight 6s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes gridMove {
            from {
                background-position: 0 0, 0 0, 0 0, 0 0, 0 0;
            }

            to {
                background-position: 0 0, 0 0, 0 0, 96px 96px, 96px 96px;
            }
        }

        @keyframes scanLight {

            0%,
            45% {
                transform: translateX(-120%);
            }

            70%,
            100% {
                transform: translateX(120%);
            }
        }

        .orb {
            position: fixed;
            border-radius: 999px;
            filter: blur(70px);
            opacity: 0.75;
            pointer-events: none;
            animation: orbFloat 10s ease-in-out infinite alternate;
        }

        .orb-1 {
            width: 340px;
            height: 340px;
            top: -90px;
            left: -80px;
            background: rgba(59, 130, 246, 0.35);
        }

        .orb-2 {
            width: 420px;
            height: 420px;
            right: -140px;
            bottom: -130px;
            background: rgba(236, 72, 153, 0.28);
            animation-delay: -3s;
        }

        .orb-3 {
            width: 280px;
            height: 280px;
            top: 45%;
            left: 55%;
            background: rgba(34, 211, 238, 0.18);
            animation-delay: -6s;
        }

        @keyframes orbFloat {
            from {
                transform: translate3d(0, 0, 0) scale(1);
            }

            to {
                transform: translate3d(45px, -35px, 0) scale(1.12);
            }
        }

        .wrapper {
            width: 100%;
            max-width: 520px;
            position: relative;
            z-index: 5;
        }

        .forgot-card {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 44px 36px 34px;
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            box-shadow:
                0 30px 90px rgba(0, 0, 0, 0.55),
                0 0 45px rgba(34, 211, 238, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.16);
            animation: cardEnter 0.8s ease both;
            clip-path: polygon(0% 0%, 93% 0%, 100% 18%, 100% 100%, 0% 100%);
        }

        .forgot-card::before {
            content: "";
            position: absolute;
            inset: -2px;
            background: conic-gradient(from 180deg,
                    transparent,
                    rgba(34, 211, 238, 0.85),
                    rgba(59, 130, 246, 0.75),
                    rgba(236, 72, 153, 0.75),
                    transparent);
            animation: borderSpin 7s linear infinite;
            z-index: -2;
        }

        .forgot-card::after {
            content: "";
            position: absolute;
            inset: 1px;
            background: rgba(7, 13, 31, 0.90);
            border-radius: 28px;
            z-index: -1;
        }

        .forgot-card .spark-layer {
            position: absolute;
            inset: -40% -40%;
            background:
                radial-gradient(circle at 20% 30%, rgba(34, 211, 238, 0.13), transparent 42%),
                radial-gradient(circle at 70% 60%, rgba(236, 72, 153, 0.12), transparent 44%),
                radial-gradient(circle at 40% 80%, rgba(139, 92, 246, 0.10), transparent 42%);
            filter: blur(26px);
            opacity: 1;
            animation: drift 9s ease-in-out infinite alternate;
            mix-blend-mode: screen;
            pointer-events: none;
        }

        .forgot-card .aurora {
            position: absolute;
            inset: -60% -60%;
            background:
                radial-gradient(circle at 20% 30%, rgba(34, 211, 238, 0.18), transparent 45%),
                radial-gradient(circle at 70% 30%, rgba(59, 130, 246, 0.14), transparent 48%),
                radial-gradient(circle at 60% 70%, rgba(236, 72, 153, 0.14), transparent 50%),
                radial-gradient(circle at 30% 85%, rgba(139, 92, 246, 0.13), transparent 48%);
            filter: blur(34px);
            opacity: 0.9;
            transform: rotate(-8deg);
            animation: auroraMove 12s ease-in-out infinite alternate;
            mix-blend-mode: screen;
            pointer-events: none;
        }

        .forgot-card .shimmer {
            position: absolute;
            inset: -10% -10%;
            background:
                linear-gradient(120deg,
                    transparent 0%,
                    rgba(255, 255, 255, 0.06) 42%,
                    rgba(34, 211, 238, 0.10) 50%,
                    rgba(255, 255, 255, 0.06) 58%,
                    transparent 100%);
            transform: translateX(-120%) rotate(6deg);
            animation: shimmerSweep 5.8s ease-in-out infinite;
            opacity: 0.65;
            pointer-events: none;
        }

        .forgot-card .dots {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.10) 1px, transparent 1px);
            background-size: 26px 26px;
            opacity: 0.46;
            mask-image: radial-gradient(circle at 40% 35%, black 30%, transparent 70%);
            animation: dotsMove 14s linear infinite;
            pointer-events: none;
        }

        @keyframes drift {
            from {
                transform: translate3d(0, 0, 0) rotate(0deg);
            }

            to {
                transform: translate3d(40px, -28px, 0) rotate(6deg);
            }
        }

        @keyframes dotsMove {
            from {
                background-position: 0 0;
            }

            to {
                background-position: 70px 90px;
            }
        }

        @keyframes auroraMove {
            from {
                transform: translate3d(-30px, 10px, 0) rotate(-10deg) scale(1.02);
            }

            to {
                transform: translate3d(40px, -18px, 0) rotate(8deg) scale(1.08);
            }
        }

        @keyframes shimmerSweep {
            0% {
                transform: translateX(-120%) rotate(6deg);
                opacity: 0.15;
            }

            25% {
                opacity: 0.65;
            }

            55% {
                opacity: 0.45;
            }

            100% {
                transform: translateX(120%) rotate(6deg);
                opacity: 0.12;
            }
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(28px) scale(0.96);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes borderSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .header {
            text-align: left;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .title {
            font-size: 1.7rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .subtitle {
            margin-top: 6px;
            color: rgba(148, 163, 184, 0.9);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .badge-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 16px;
            border: 1px solid rgba(34, 211, 238, 0.18);
            background: rgba(34, 211, 238, 0.06);
            color: rgba(226, 232, 240, 0.92);
            font-size: 0.82rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .form-group {
            position: relative;
            margin-top: 18px;
        }

        .form-input {
            width: 100%;
            height: 56px;
            padding: 0 18px 0 52px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.13);
            border-radius: 17px;
            outline: none;
            color: var(--white);
            font-size: 1rem;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .form-input::placeholder {
            color: rgba(148, 163, 184, 0.85);
        }

        .form-input:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(34, 211, 238, 0.34);
        }

        .form-input:focus {
            background: rgba(255, 255, 255, 0.095);
            border-color: var(--cyan);
            box-shadow: 0 0 0 4px rgba(34, 211, 238, 0.12), 0 0 26px rgba(34, 211, 238, 0.18);
        }

        .form-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 1rem;
            transition: 0.3s ease;
        }

        .form-input:focus+i {
            color: var(--cyan);
            transform: translateY(-50%) scale(1.12);
        }

        .hint-card {
            margin-top: 14px;
            border: 1px solid rgba(139, 92, 246, 0.22);
            background: rgba(139, 92, 246, 0.06);
            border-radius: 16px;
            padding: 12px 14px;
            color: rgba(226, 232, 240, 0.92);
            font-size: 0.9rem;
            line-height: 1.45;
        }

        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin-top: 22px;
            flex-wrap: wrap;
        }

        .btn {
            height: 54px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 0 18px;
            font-weight: 800;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: 0.25s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            user-select: none;
        }

        .btn-primary {
            flex: 1;
            min-width: 210px;
            background: linear-gradient(135deg, rgba(34, 211, 238, 0.22), rgba(59, 130, 246, 0.18));
            color: rgba(255, 255, 255, 0.96);
            border-color: rgba(34, 211, 238, 0.25);
            box-shadow: 0 18px 40px rgba(34, 211, 238, 0.14);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 55px rgba(34, 211, 238, 0.2);
            border-color: rgba(34, 211, 238, 0.36);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.06);
            color: rgba(226, 232, 240, 0.92);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.10);
        }

        .footer {
            margin-top: 16px;
            color: rgba(148, 163, 184, 0.85);
            font-size: 0.82rem;
            text-align: center;
        }

        .alert {
            margin-top: 14px;
            border-radius: 16px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: rgba(254, 202, 202, 0.95);
        }

        @media (max-width: 560px) {
            .forgot-card {
                padding: 36px 22px 26px;
            }

            .title {
                font-size: 1.5rem;
            }

            .badge-chip {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="wrapper">
        <div class="forgot-card">
            <div class="spark-layer"></div>
            <div class="aurora"></div>
            <div class="dots"></div>
            <div class="shimmer"></div>

            <div class="header">
                <div>
                    <div class="title">Lupa Password</div>
                    <div class="subtitle">Masukkan username. Sistem akan mencatat permintaan reset, lalu Anda bisa hubungi Supervisor untuk reset password.</div>
                </div>
                <div class="badge-chip">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Secure Request</span>
                </div>
            </div>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('forgot-password') ?>" method="post" style="margin-top: 10px;">
                <?= csrf_field() ?>
                <div class="form-group">
                    <input type="text" name="username" class="form-input" placeholder="Username" value="<?= old('username') ?>" required autocomplete="username">
                    <i class="fa-regular fa-user"></i>
                </div>

                <div class="hint-card">
                    <strong style="color: rgba(226,232,240,0.95);">Catatan:</strong>
                    Reset password dilakukan oleh Supervisor. Permintaan ini hanya untuk mempermudah pencatatan audit trail.
                </div>

                <div class="actions">
                    <a href="<?= base_url('login') ?>" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <span>Kirim Permintaan</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </div>
            </form>

            <div class="footer">
                &copy; <?= date('Y') ?> SurvApp Premium
            </div>
        </div>
    </div>
</body>

</html>