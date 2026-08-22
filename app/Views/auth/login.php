<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SurvApp Premium</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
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
            --shadow-blue: rgba(59, 130, 246, 0.45);
            --shadow-cyan: rgba(34, 211, 238, 0.35);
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
                linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(circle, black 35%, transparent 78%);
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
                    rgba(255, 255, 255, 0.15) 50%,
                    rgba(34, 211, 238, 0.08) 52%,
                    transparent 100%);
            transform: translateX(-120%);
            animation: scanLight 6s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes gridMove {
            from {
                background-position: 0 0;
            }

            to {
                background-position: 96px 96px;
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
            filter: blur(65px);
            opacity: 0.75;
            pointer-events: none;
            animation: orbFloat 10s ease-in-out infinite alternate;
        }

        .orb-1 {
            width: 320px;
            height: 320px;
            top: -90px;
            left: -80px;
            background: rgba(59, 130, 246, 0.35);
        }

        .orb-2 {
            width: 380px;
            height: 380px;
            right: -120px;
            bottom: -110px;
            background: rgba(236, 72, 153, 0.28);
            animation-delay: -3s;
        }

        .orb-3 {
            width: 260px;
            height: 260px;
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

        .login-wrapper {
            width: 100%;
            max-width: 470px;
            position: relative;
            z-index: 5;
        }

        .login-card {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 42px 36px;
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            box-shadow:
                0 30px 90px rgba(0, 0, 0, 0.55),
                0 0 45px rgba(59, 130, 246, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.16);
            animation: cardEnter 0.8s ease both;
        }

        .login-card::before {
            content: "";
            position: absolute;
            inset: -2px;
            background: conic-gradient(from 180deg,
                    transparent,
                    rgba(59, 130, 246, 0.85),
                    rgba(34, 211, 238, 0.75),
                    rgba(236, 72, 153, 0.75),
                    transparent);
            animation: borderSpin 7s linear infinite;
            z-index: -2;
        }

        .login-card::after {
            content: "";
            position: absolute;
            inset: 1px;
            background: rgba(7, 13, 31, 0.88);
            border-radius: 31px;
            z-index: -1;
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

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 86px;
            height: 86px;
            margin: 0 auto 18px;
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                linear-gradient(145deg, rgba(59, 130, 246, 0.28), rgba(34, 211, 238, 0.12)),
                rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow:
                0 0 34px rgba(34, 211, 238, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.18);
            animation: logoPulse 2.4s ease-in-out infinite;
        }

        .logo-icon i {
            font-size: 2.65rem;
            background: linear-gradient(135deg, #ffffff, var(--cyan), var(--blue));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 14px rgba(34, 211, 238, 0.55));
        }

        @keyframes logoPulse {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-6px) rotate(2deg);
            }
        }

        .login-header h1 {
            font-size: 2.35rem;
            font-weight: 900;
            letter-spacing: -1px;
            line-height: 1;
            background: linear-gradient(90deg, #ffffff, var(--cyan), var(--blue), #ffffff);
            background-size: 240% auto;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: titleGradient 4s linear infinite;
        }

        @keyframes titleGradient {
            to {
                background-position: 240% center;
            }
        }

        .login-header p {
            margin-top: 10px;
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 16px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
            line-height: 1.4;
            animation: alertEnter 0.45s ease both;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.32);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.32);
            color: #86efac;
        }

        @keyframes alertEnter {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            position: relative;
            margin-bottom: 18px;
        }

        .form-group>i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 1rem;
            transition: 0.3s ease;
        }

        .toggle-password-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            color: rgba(148, 163, 184, 0.9);
            padding: 0;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s ease;
        }

        .toggle-password-btn:hover {
            background: rgba(255, 255, 255, 0.06);
            color: rgba(226, 232, 240, 0.95);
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
            font-weight: 500;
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
            box-shadow:
                0 0 0 4px rgba(34, 211, 238, 0.12),
                0 0 26px rgba(34, 211, 238, 0.18);
        }

        .form-input:focus+i {
            color: var(--cyan);
            transform: translateY(-50%) scale(1.12);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 8px 0 24px;
            font-size: 0.88rem;
            color: var(--muted);
        }

        .form-options a {
            color: var(--cyan);
            text-decoration: none;
            transition: 0.25s ease;
        }

        .form-options a:hover {
            color: #ffffff;
            text-shadow: 0 0 12px rgba(34, 211, 238, 0.7);
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            cursor: pointer;
            user-select: none;
        }

        .checkbox-container input {
            display: none;
        }

        .custom-checkbox {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            margin-right: 8px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            transition: 0.25s ease;
        }

        .checkbox-container input:checked+.custom-checkbox {
            background: linear-gradient(135deg, var(--blue), var(--cyan));
            border-color: var(--cyan);
            box-shadow: 0 0 14px rgba(34, 211, 238, 0.5);
        }

        .checkbox-container input:checked+.custom-checkbox::after {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 0.68rem;
            color: #ffffff;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .btn-submit {
            width: 100%;
            height: 57px;
            border: none;
            border-radius: 18px;
            cursor: pointer;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: 0.2px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--blue), var(--cyan), var(--purple));
            background-size: 220% auto;
            box-shadow:
                0 12px 28px rgba(37, 99, 235, 0.38),
                0 0 24px rgba(34, 211, 238, 0.24);
            transition: 0.3s ease;
            animation: buttonGradient 3s linear infinite;
        }

        .btn-submit::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 70%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            transition: 0.5s ease;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow:
                0 18px 40px rgba(37, 99, 235, 0.45),
                0 0 38px rgba(34, 211, 238, 0.38);
        }

        .btn-submit:hover::before {
            left: 130%;
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        @keyframes buttonGradient {
            to {
                background-position: 220% center;
            }
        }

        .demo-accounts {
            margin-top: 28px;
            padding: 18px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.045);
            border: 1px dashed rgba(255, 255, 255, 0.16);
            animation: demoEnter 0.9s ease 0.25s both;
        }

        @keyframes demoEnter {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .demo-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--cyan);
            font-size: 0.82rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .demo-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: var(--muted);
            font-size: 0.82rem;
            padding: 8px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
        }

        .demo-item:first-of-type {
            border-top: none;
        }

        code {
            color: #ffffff;
            background: rgba(34, 211, 238, 0.12);
            border: 1px solid rgba(34, 211, 238, 0.18);
            padding: 2px 7px;
            border-radius: 8px;
            font-size: 0.78rem;
        }

        .login-footer {
            text-align: center;
            margin-top: 22px;
            color: var(--muted);
            font-size: 0.8rem;
            position: relative;
            z-index: 3;
        }

        @media (max-width: 520px) {
            body {
                padding: 16px;
                overflow-y: auto;
            }

            .login-card {
                padding: 34px 24px;
                border-radius: 26px;
            }

            .login-card::after {
                border-radius: 25px;
            }

            .login-header h1 {
                font-size: 2rem;
            }

            .logo-icon {
                width: 76px;
                height: 76px;
                border-radius: 24px;
            }

            .logo-icon i {
                font-size: 2.25rem;
            }

            .form-options {
                align-items: flex-start;
                flex-direction: column;
            }

            .demo-item {
                align-items: flex-start;
                flex-direction: column;
                gap: 6px;
            }
        }
    </style>
</head>

<body>

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-icon">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <h1>SurvApp</h1>
                <p>Sistem Informasi Inventory & Lapangan</p>
            </div>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="form-group">
                    <input
                        type="text"
                        name="username"
                        class="form-input"
                        placeholder="Username"
                        value="<?= old('username') ?>"
                        required
                        autocomplete="username">
                    <i class="fa-regular fa-user"></i>
                </div>

                <div class="form-group">
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        class="form-input"
                        placeholder="Password"
                        required
                        autocomplete="current-password"
                        style="padding-right: 56px;">
                    <i class="fa-solid fa-key"></i>
                    <button type="button" class="toggle-password-btn" aria-label="Tampilkan/Sembunyikan password" onclick="toggleLoginPassword(this)">
                        <i class="fa-regular fa-eye" data-eye="on"></i>
                        <i class="fa-regular fa-eye-slash" data-eye="off" style="display: none;"></i>
                    </button>
                </div>

                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" name="remember">
                       f <span class="custom-checkbox"></span>
                        Ingat Saya
                    </label>

                    <a href="<?= base_url('forgot-password') ?>">Lupa Sandi?</a>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Masuk Sekarang</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="demo-accounts">
                <div class="demo-title">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Akun Demo</span>
                </div>

                <div class="demo-item">
                    <span>Role Supervisor: <code>sep.ptsi</code></span>
                    <span>Sandi: <code>password</code></span>
                </div>

                <div class="demo-item">
                    <span>Role QC: <code>bima.ptsi</code></span>
                    <span>Sandi: <code>password</code></span>
                </div>

                <div class="demo-item">
                    <span>Role Surveyor: <code>tim1</code></span>
                    <span>Sandi: <code>password</code></span>
                </div>

                <div class="demo-item">
                    <span>Role Surveyor: <code>tim2</code></span>
                    <span>Sandi: <code>password</code></span>
                </div>
            </div>
        </div>

        <div class="login-footer">
            <p>&copy; 2026 SurvApp Premium. Dibuat oleh Ikoo.</p>
        </div>
    </div>

    <script>
        function toggleLoginPassword(btn) {
            const input = document.getElementById('login-password');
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

</body>

</html>
