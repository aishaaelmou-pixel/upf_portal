<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - UPF Portal</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('upf-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --login-bg: #eef3f8;
            --login-panel: rgba(255, 255, 255, 0.9);
            --login-card: #ffffff;
            --login-text: #0f172a;
            --login-muted: #64748b;
            --login-line: #dbe4ef;
            --login-primary: #155bd5;
            --login-primary-2: #0f766e;
            --login-navy: #101d33;
            --login-soft: #f8fafc;
        }

        [data-theme="dark"] {
            --login-bg: #101827;
            --login-panel: rgba(17, 24, 39, 0.92);
            --login-card: #172235;
            --login-text: #f8fafc;
            --login-muted: #cbd5e1;
            --login-line: #334155;
            --login-primary: #60a5fa;
            --login-primary-2: #2dd4bf;
            --login-navy: #0b1220;
            --login-soft: #111827;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--login-text);
            background:
                linear-gradient(135deg, rgba(21, 91, 213, 0.09), rgba(15, 118, 110, 0.08)),
                var(--login-bg);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(420px, 0.92fr) minmax(460px, 1.08fr);
            padding: 22px;
            gap: 22px;
        }

        .login-brand {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: calc(100vh - 44px);
            padding: 38px;
            color: #ffffff;
            background:
                linear-gradient(145deg, #101d33 0%, #1f3f74 58%, #0f766e 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 26px;
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.24);
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo-box {
            display: grid;
            place-items: center;
            width: 116px;
            height: 76px;
            padding: 10px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 16px 38px rgba(0, 0, 0, 0.18);
        }

        .brand-logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .brand-name {
            margin: 0;
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: 0;
        }

        .brand-subtitle {
            margin: 2px 0 0;
            color: rgba(255, 255, 255, 0.78);
        }

        .brand-content h1 {
            max-width: 620px;
            margin: 0 0 16px;
            font-size: clamp(2rem, 4vw, 4.1rem);
            line-height: 1;
            letter-spacing: 0;
            font-weight: 850;
        }

        .brand-content p {
            max-width: 560px;
            margin: 0;
            color: rgba(255, 255, 255, 0.82);
            font-size: 1.03rem;
            line-height: 1.7;
        }

        .brand-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 28px;
        }

        .brand-metric {
            padding: 16px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(14px);
        }

        .brand-metric strong {
            display: block;
            font-size: 1.35rem;
            line-height: 1;
        }

        .brand-metric span {
            display: block;
            margin-top: 8px;
            color: rgba(255, 255, 255, 0.76);
            font-size: 0.88rem;
        }

        .brand-features {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin: 28px 0 0;
            padding: 0;
            list-style: none;
        }

        .brand-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.94rem;
        }

        .brand-features i {
            display: grid;
            place-items: center;
            flex: 0 0 34px;
            width: 34px;
            height: 34px;
            color: #99f6e4;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
        }

        .login-panel {
            position: relative;
            display: grid;
            place-items: center;
            min-height: calc(100vh - 44px);
            padding: 38px 22px;
            background: var(--login-panel);
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 26px;
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.12);
        }

        .theme-auth-toggle {
            position: absolute;
            top: 22px;
            right: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            color: var(--login-text);
            background: var(--login-card);
            border: 1px solid var(--login-line);
            border-radius: 14px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
        }

        .auth-lang-switcher {
            position: absolute;
            top: 22px;
            left: 22px;
            display: inline-flex;
            gap: 4px;
            padding: 4px;
            background: var(--login-card);
            border: 1px solid var(--login-line);
            border-radius: 14px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
        }

        .auth-lang-switcher a {
            min-width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--login-muted);
            text-decoration: none;
            font-size: .78rem;
            font-weight: 850;
            border-radius: 10px;
        }

        .auth-lang-switcher a.active {
            color: #fff;
            background: linear-gradient(135deg, #155bd5, #0f766e);
        }

        .login-card {
            width: min(100%, 470px);
        }

        .login-card-header {
            margin-bottom: 24px;
        }

        .login-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 7px 11px;
            color: var(--login-primary-2);
            background: rgba(15, 118, 110, 0.09);
            border: 1px solid rgba(15, 118, 110, 0.18);
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 750;
        }

        .login-card h2 {
            margin: 0 0 8px;
            color: var(--login-text);
            font-size: 2rem;
            font-weight: 850;
            letter-spacing: 0;
        }

        .login-card-header p,
        .form-label,
        .form-check-label,
        .text-muted {
            color: var(--login-muted) !important;
        }

        .form-label {
            margin-bottom: 8px;
            font-weight: 750;
        }

        .input-group-icon {
            position: relative;
        }

        .input-group-icon > i {
            position: absolute;
            left: 16px;
            top: 50%;
            z-index: 2;
            transform: translateY(-50%);
            color: var(--login-muted);
            font-size: 1rem;
        }

        .input-group-icon .form-control {
            min-height: 54px;
            padding-left: 46px;
            color: var(--login-text);
            background: var(--login-card);
            border: 1px solid var(--login-line);
            border-radius: 16px !important;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.04);
            font-size: 0.98rem;
        }

        .input-group-icon .form-control:focus {
            border-color: rgba(21, 91, 213, 0.62);
            box-shadow: 0 0 0 4px rgba(21, 91, 213, 0.12);
        }

        .toggle-password {
            z-index: 5;
            width: 42px;
            height: 42px;
            color: #2563eb !important;
            background: rgba(37, 99, 235, 0.1) !important;
            border: 1px solid rgba(37, 99, 235, 0.18) !important;
            border-radius: 12px;
        }

        .toggle-password i {
            color: inherit !important;
        }

        .toggle-password:hover {
            color: #ffffff !important;
            background: #2563eb !important;
            border-color: #2563eb !important;
        }

        [data-theme="dark"] .toggle-password {
            color: #dbeafe !important;
            background: rgba(96, 165, 250, 0.18) !important;
            border-color: rgba(147, 197, 253, 0.32) !important;
        }

        [data-theme="dark"] .toggle-password:hover {
            color: #ffffff !important;
            background: rgba(37, 99, 235, 0.9) !important;
            border-color: rgba(147, 197, 253, 0.7) !important;
        }

        .form-check-input {
            border-color: var(--login-line);
        }

        .form-check-input:checked {
            background-color: var(--login-primary);
            border-color: var(--login-primary);
        }

        .text-upf-link,
        .login-back-link {
            color: var(--login-primary) !important;
            font-weight: 750;
        }

        .btn-upf {
            min-height: 54px;
            color: #ffffff !important;
            background: linear-gradient(135deg, #155bd5, #0f766e);
            border: 0;
            border-radius: 16px;
            box-shadow: 0 16px 32px rgba(21, 91, 213, 0.22);
            font-weight: 800;
        }

        .btn-upf:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 38px rgba(21, 91, 213, 0.28);
        }

        .auth-divider {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 22px 0;
            color: var(--login-muted);
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--login-line);
        }

        .sso-buttons {
            display: grid;
            gap: 10px;
            margin-bottom: 20px;
        }

        .sso-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .btn-sso {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 11px 14px;
            color: var(--login-text);
            background: var(--login-card);
            border: 1px solid var(--login-line);
            border-radius: 15px;
            font-weight: 750;
            text-decoration: none;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.05);
        }

        .btn-sso:hover {
            color: var(--login-primary);
            border-color: rgba(21, 91, 213, 0.36);
            transform: translateY(-1px);
        }

        .demo-accounts {
            margin-top: 18px;
            padding: 16px;
            background: var(--login-soft);
            border: 1px solid var(--login-line);
            border-radius: 18px;
        }

        .demo-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            color: var(--login-text);
            font-weight: 800;
            font-size: 0.9rem;
        }

        [data-theme="dark"] .demo-title,
        [data-theme="dark"] .demo-password {
            color: #e2e8f0 !important;
        }

        [data-theme="dark"] .demo-password code {
            color: #ffffff !important;
            background: rgba(96, 165, 250, 0.18) !important;
        }

        .demo-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            margin-top: 8px;
            padding: 10px 12px;
            color: var(--login-text);
            background: var(--login-card);
            border: 1px solid var(--login-line);
            border-radius: 14px;
            text-align: left;
            font-weight: 700;
        }

        [data-theme="dark"] .demo-btn {
            color: #f8fafc !important;
            background: #1e293b !important;
            border-color: rgba(148, 163, 184, 0.24) !important;
        }

        [data-theme="dark"] .demo-btn:hover {
            color: #ffffff !important;
            background: #263449 !important;
            border-color: rgba(96, 165, 250, 0.45) !important;
        }

        [data-theme="light"] .demo-btn {
            color: #0f172a !important;
            background: #ffffff !important;
        }

        .demo-btn:hover {
            border-color: rgba(21, 91, 213, 0.36);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
        }

        .demo-btn i {
            color: var(--login-primary) !important;
            font-size: 1.05rem;
        }

        .demo-password {
            margin: 10px 0 0;
            color: var(--login-muted);
            font-size: 0.84rem;
        }

        .demo-password code {
            color: var(--login-text);
            background: rgba(21, 91, 213, 0.09);
            border-radius: 8px;
            padding: 2px 7px;
        }

        .alert {
            border-radius: 16px !important;
        }

        .modal-content {
            color: var(--login-text);
            background: var(--login-card);
        }

        .biometric-icon-container {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 118px;
            height: 118px;
            border-radius: 32px;
            background: rgba(21, 91, 213, 0.09);
        }

        .scanner-bar {
            position: absolute;
            left: 22px;
            right: 22px;
            top: 28px;
            height: 3px;
            display: none;
            background: var(--login-primary-2);
            border-radius: 999px;
            animation: scanMove 1.4s ease-in-out infinite;
        }

        @keyframes scanMove {
            0%, 100% { transform: translateY(0); opacity: 0.45; }
            50% { transform: translateY(54px); opacity: 1; }
        }

        @media (max-width: 1020px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-brand {
                min-height: auto;
            }

            .brand-content {
                margin-top: 72px;
            }

            .login-panel {
                min-height: auto;
            }
        }

        @media (max-width: 640px) {
            .login-shell {
                padding: 0;
                gap: 0;
            }

            .login-brand {
                display: none;
            }

            .login-panel {
                min-height: 100vh;
                padding: 78px 16px 24px;
                border: 0;
                border-radius: 0;
            }

            .theme-auth-toggle {
                top: 16px;
                right: 16px;
            }

            .login-card h2 {
                font-size: 1.7rem;
            }

        /* Masquer l'interface Google Translate pour une intégration invisible premium */
        .goog-te-banner-frame,
        .goog-te-banner,
        .skiptranslate,
        #goog-gt-tt,
        .goog-te-balloon-frame {
            display: none !important;
        }
        body {
            top: 0px !important;
        }
        .goog-text-highlight {
            background-color: transparent !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body>
<main class="login-shell">
    <section class="login-brand" aria-label="Présentation UPF Portal">
        <div class="brand-top">
            <div class="brand-logo-box">
                <img src="{{ asset('images/upf-logo.svg') }}" alt="UPF University">
            </div>
            <div>
                <p class="brand-name">UPF Portal</p>
                <p class="brand-subtitle">Université Privée de Fès</p>
            </div>
        </div>

        <div class="brand-content">
            <h1>Un accès clair à toute votre vie universitaire.</h1>
            <p>Consultez vos cours, vos notes, vos absences, vos demandes administratives et votre suivi académique depuis un espace unique, sécurisé et adapté à chaque rôle.</p>

            <div class="brand-metrics">
                <div class="brand-metric">
                    <strong>24/7</strong>
                    <span>Accès étudiant</span>
                </div>
                <div class="brand-metric">
                    <strong>IA</strong>
                    <span>Assistant académique</span>
                </div>
                <div class="brand-metric">
                    <strong>PDF</strong>
                    <span>Documents instantanés</span>
                </div>
            </div>

            <ul class="brand-features">
                <li><i class="bi bi-journal-check"></i> Notes et absences</li>
                <li><i class="bi bi-mortarboard"></i> Espace cours</li>
                <li><i class="bi bi-calendar3"></i> Emploi du temps</li>
                <li><i class="bi bi-shield-lock"></i> Connexion sécurisée</li>
            </ul>
        </div>

        <p class="brand-subtitle mb-0">Projet de Fin de Module 2025/2026</p>
    </section>

    <section class="login-panel">
        <div class="auth-lang-switcher" aria-label="Langue">
            <a href="{{ route('locale.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">FR</a>
            <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
            <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">AR</a>
        </div>
        <button type="button" class="theme-auth-toggle" id="themeAuthToggle" aria-label="Changer le thème">
            <i class="bi bi-moon-stars"></i>
        </button>

        <div class="login-card">
            <div class="login-card-header">
                <span class="login-eyebrow"><i class="bi bi-shield-check"></i> Connexion sécurisée</span>
                <h2>Connexion</h2>
                <p class="mb-0">Accédez à votre espace selon votre rôle.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4 p-3 text-start small" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important;">
                    <i class="bi bi-info-circle-fill me-2 fs-6 text-success"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-4 p-3 text-start small" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-6 text-danger"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="email">Adresse email</label>
                    <div class="input-group-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required autofocus placeholder="nom@upf.ma">
                    </div>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Mot de passe</label>
                    <div class="input-group-icon position-relative">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" id="password" class="form-control form-control-lg pe-5" required placeholder="Votre mot de passe">
                        <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y toggle-password"
                                data-toggle-password="#password" tabindex="-1" aria-label="Afficher le mot de passe">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-4 d-flex justify-content-between align-items-center gap-3">
                    <div class="form-check mb-0">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Rester connecté</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-decoration-none small text-upf-link">Mot de passe oublié ?</a>
                </div>

                <button type="submit" class="btn btn-upf w-100 btn-lg py-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                </button>
            </form>

            <div class="auth-divider"><span>ou continuer avec</span></div>

            <div class="sso-buttons">
                <a href="{{ route('auth.google') }}" class="btn-sso">
                    <i class="bi bi-google"></i> Google
                </a>
                <a href="{{ route('auth.microsoft') }}" class="btn-sso">
                    <i class="bi bi-microsoft"></i> Microsoft
                </a>
                <div class="sso-grid">
                    <a href="{{ route('login.qr') }}" class="btn-sso">
                        <i class="bi bi-qr-code-scan"></i> QR Code
                    </a>
                    <button type="button" class="btn-sso" id="btnBiometricLogin">
                        <i class="bi bi-fingerprint"></i> Biométrie
                    </button>
                </div>
            </div>

            <p class="text-center mb-3">
                <span class="text-muted">Pas encore de compte ?</span>
                <a href="{{ route('register') }}" class="text-decoration-none ms-1 text-upf-link">S'inscrire</a>
            </p>

            <p class="text-center mb-0">
                <a href="{{ route('landing') }}" class="text-decoration-none small login-back-link"><i class="bi bi-arrow-left"></i> Retour à l'accueil</a>
            </p>

            <div class="demo-accounts">
                <div class="demo-title"><i class="bi bi-lightning-charge"></i> Connexion rapide démo</div>
                <button type="button" class="demo-btn" data-demo-email="admin@upf.ma">
                    <i class="bi bi-shield-check"></i> Administration - admin@upf.ma
                </button>
                <button type="button" class="demo-btn" data-demo-email="mkzadri@upf.ma">
                    <i class="bi bi-person-workspace"></i> Professeur - mkzadri@upf.ma
                </button>
                <button type="button" class="demo-btn" data-demo-email="etudiant1@upf.ma">
                    <i class="bi bi-mortarboard"></i> Étudiant - etudiant1@upf.ma
                </button>
                <p class="demo-password">Mot de passe : <code>password</code></p>
            </div>
        </div>
    </section>
</main>

<div class="modal fade" id="biometricModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center py-4 px-3" style="border-radius:22px; border:none; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);">
            <div class="modal-body">
                <div class="biometric-icon-container mb-3 mx-auto">
                    <i class="bi bi-fingerprint" id="biometricIcon" style="font-size: 4.5rem; color: var(--login-primary); transition: all 0.3s ease;"></i>
                    <div class="scanner-bar" id="scannerBar"></div>
                </div>
                <h4 class="fw-bold mb-1" id="biometricTitle">Authentification biométrique</h4>
                <p class="text-muted small mb-3" id="biometricStatus">Choisissez le compte à connecter via biométrie.</p>

                {{-- Sélecteur de compte --}}
                <div id="biometricAccountSelector">
                    @foreach([['email'=>'admin@upf.ma','name'=>'Administration UPF','icon'=>'bi-shield-check'],['email'=>'mkzadri@upf.ma','name'=>'Pr. Marwane Kzadri','icon'=>'bi-person-workspace'],['email'=>'etudiant1@upf.ma','name'=>'Amine Alami','icon'=>'bi-mortarboard']] as $acc)
                    <button type="button" class="btn w-100 mb-2 text-start d-flex align-items-center gap-2"
                        style="border:1px solid var(--login-line);border-radius:12px;padding:.65rem .9rem;background:var(--login-soft);font-weight:700;color:var(--login-text);"
                        onclick="selectBiometricAccount('{{ $acc['email'] }}', '{{ $acc['name'] }}')">
                        <i class="bi {{ $acc['icon'] }}" style="color:var(--login-primary);font-size:1.1rem;"></i>
                        <div>
                            <div style="font-size:.88rem;">{{ $acc['name'] }}</div>
                            <div style="font-size:.74rem;color:var(--login-muted);">{{ $acc['email'] }}</div>
                        </div>
                    </button>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center gap-2 mt-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Annuler</button>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="biometricLoginForm" action="{{ route('login.biometric') }}" method="POST" class="d-none">
    @csrf
    <input type="hidden" name="biometric_token" id="biometricToken" value="biometric-scan">
    <input type="hidden" name="selected_email" id="biometricSelectedEmail" value="">
</form>

<script>
    window.UPF_LOCALE = @json(app()->getLocale());

    // Intégration invisible automatique Google Translate
    (function() {
        const locale = window.UPF_LOCALE || 'fr';
        
        function setGTinterfaceCookie(lang) {
            const domain = window.location.hostname;
            document.cookie = "googtrans=/fr/" + lang + "; path=/";
            document.cookie = "googtrans=/fr/" + lang + "; path=/; domain=" + domain;
            const parts = domain.split('.');
            if (parts.length > 2) {
                const rootDomain = parts.slice(-2).join('.');
                document.cookie = "googtrans=/fr/" + lang + "; path=/; domain=." + rootDomain;
            }
        }
        
        if (locale !== 'fr') {
            setGTinterfaceCookie(locale);
            
            // Crée le div de traduction s'il n'existe pas
            document.addEventListener('DOMContentLoaded', function() {
                if (!document.getElementById('google_translate_element')) {
                    const gtDiv = document.createElement('div');
                    gtDiv.id = 'google_translate_element';
                    gtDiv.style.display = 'none';
                    document.body.appendChild(gtDiv);
                }
            });
            
            window.googleTranslateElementInit = function() {
                new google.translate.TranslateElement({
                    pageLanguage: 'fr',
                    includedLanguages: 'fr,en,ar',
                    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                    autoDisplay: false
                }, 'google_translate_element');
            };
            
            const script = document.createElement('script');
            script.type = 'text/javascript';
            script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            script.async = true;
            document.head.appendChild(script);
        } else {
            // Nettoyage des cookies de traduction
            document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=" + window.location.hostname;
            const parts = window.location.hostname.split('.');
            if (parts.length > 2) {
                const rootDomain = parts.slice(-2).join('.');
                document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=." + rootDomain;
            }
        }
    })();
    window.UPF_AUTH_TRANSLATIONS = {
        en: {
            'Connexion sécurisée': 'Secure login',
            'Connexion': 'Login',
            'Accédez à votre espace selon votre rôle.': 'Access your space according to your role.',
            'Adresse email': 'Email address',
            'Mot de passe': 'Password',
            'Votre mot de passe': 'Your password',
            'Rester connecté': 'Keep me signed in',
            'Mot de passe oublié ?': 'Forgot password?',
            'Se connecter': 'Sign in',
            'ou continuer avec': 'or continue with',
            'Biométrie': 'Biometrics',
            'Pas encore de compte ?': 'No account yet?',
            "S'inscrire": 'Register',
            "Retour à l'accueil": 'Back to home',
            'Connexion rapide démo': 'Quick demo login',
            'Administration - admin@upf.ma': 'Administration - admin@upf.ma',
            'Professeur - mkzadri@upf.ma': 'Professor - mkzadri@upf.ma',
            'Étudiant - etudiant1@upf.ma': 'Student - etudiant1@upf.ma',
            'Mot de passe :': 'Password:',
            'Un accès clair à toute votre vie universitaire.': 'Clear access to your whole university life.',
            'Consultez vos cours, vos notes, vos absences, vos demandes administratives et votre suivi académique depuis un espace unique, sécurisé et adapté à chaque rôle.': 'View your courses, grades, absences, administrative requests and academic tracking from one secure role-based space.',
            'Accès étudiant': 'Student access',
            'Assistant académique': 'Academic assistant',
            'Documents instantanés': 'Instant documents',
            'Notes et absences': 'Grades and absences',
            'Espace cours': 'Course space',
            'Emploi du temps': 'Timetable',
            'Connexion sécurisée': 'Secure login'
        },
        ar: {
            'Connexion sécurisée': 'تسجيل دخول آمن',
            'Connexion': 'تسجيل الدخول',
            'Accédez à votre espace selon votre rôle.': 'ادخل إلى فضائك حسب دورك.',
            'Adresse email': 'البريد الإلكتروني',
            'Mot de passe': 'كلمة المرور',
            'Votre mot de passe': 'كلمة المرور الخاصة بك',
            'Rester connecté': 'البقاء متصلا',
            'Mot de passe oublié ?': 'نسيت كلمة المرور؟',
            'Se connecter': 'تسجيل الدخول',
            'ou continuer avec': 'أو المتابعة عبر',
            'Biométrie': 'البيومتري',
            'Pas encore de compte ?': 'ليس لديك حساب؟',
            "S'inscrire": 'إنشاء حساب',
            "Retour à l'accueil": 'العودة إلى الرئيسية',
            'Connexion rapide démo': 'دخول تجريبي سريع',
            'Administration - admin@upf.ma': 'الإدارة - admin@upf.ma',
            'Professeur - mkzadri@upf.ma': 'الأستاذ - mkzadri@upf.ma',
            'Étudiant - etudiant1@upf.ma': 'الطالب - etudiant1@upf.ma',
            'Mot de passe :': 'كلمة المرور:',
            'Un accès clair à toute votre vie universitaire.': 'ولوج واضح لكل حياتك الجامعية.',
            'Consultez vos cours, vos notes, vos absences, vos demandes administratives et votre suivi académique depuis un espace unique, sécurisé et adapté à chaque rôle.': 'اطلع على الدروس والنقط والغيابات والطلبات الإدارية والمتابعة الأكاديمية من فضاء واحد آمن ومناسب لكل دور.',
            'Accès étudiant': 'ولوج الطالب',
            'Assistant académique': 'مساعد أكاديمي',
            'Documents instantanés': 'وثائق فورية',
            'Notes et absences': 'النقط والغيابات',
            'Espace cours': 'فضاء الدروس',
            'Emploi du temps': 'استعمال الزمن'
        }
    };

    function applyAuthTranslations() {
        const locale = window.UPF_LOCALE || 'fr';
        if (locale === 'fr') return;
        const dict = window.UPF_AUTH_TRANSLATIONS[locale] || {};
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);
        nodes.forEach(node => {
            const text = node.nodeValue.trim().replace(/\s+/g, ' ');
            if (dict[text]) node.nodeValue = node.nodeValue.replace(text, dict[text]);
        });
        document.querySelectorAll('[placeholder],[aria-label],[title]').forEach(el => {
            ['placeholder', 'aria-label', 'title'].forEach(attr => {
                const value = el.getAttribute(attr);
                if (value && dict[value]) el.setAttribute(attr, dict[value]);
            });
        });
    }

    function selectBiometricAccount(email, name) {
        document.getElementById('biometricSelectedEmail').value = email;
        const icon = document.getElementById('biometricIcon');
        const status = document.getElementById('biometricStatus');
        if (icon) { icon.className = 'bi bi-check-circle-fill'; icon.style.color = '#10b981'; }
        if (status) status.textContent = 'Identité vérifiée — ' + name;
        const selector = document.getElementById('biometricAccountSelector');
        if (selector) selector.style.opacity = '0.5';
        setTimeout(() => { document.getElementById('biometricLoginForm').submit(); }, 800);
    }

    document.addEventListener('DOMContentLoaded', function() {
        applyAuthTranslations();

        const themeToggle = document.getElementById('themeAuthToggle');
        const themeIcon = themeToggle ? themeToggle.querySelector('i') : null;

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('upf-theme', theme);
            if (themeIcon) {
                themeIcon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
            }
        }

        setTheme(document.documentElement.getAttribute('data-theme') || 'light');

        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                setTheme(current);
            });
        }

        const toggleBtn = document.querySelector('[data-toggle-password]');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                const target = document.querySelector(this.getAttribute('data-toggle-password'));
                const icon = this.querySelector('i');
                if (target.type === 'password') {
                    target.type = 'text';
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    target.type = 'password';
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        }

        document.querySelectorAll('.demo-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelector('input[name="email"]').value = this.getAttribute('data-demo-email');
                document.querySelector('input[name="password"]').value = 'password';
            });
        });

        const biometricBtn = document.getElementById('btnBiometricLogin');
        const biometricModalEl = document.getElementById('biometricModal');
        let biometricModal = null;

        if (biometricBtn && biometricModalEl && window.bootstrap && bootstrap.Modal) {
            biometricModal = new bootstrap.Modal(biometricModalEl);
            biometricBtn.addEventListener('click', function() {
                biometricModal.show();
                resetBiometricUI();
                startBiometricScan();
            });
        }

        function resetBiometricUI() {
            const icon = document.getElementById('biometricIcon');
            const status = document.getElementById('biometricStatus');
            const scanner = document.getElementById('scannerBar');

            icon.style.color = 'var(--login-primary)';
            icon.className = 'bi bi-fingerprint';
            status.innerText = 'Veuillez scanner votre empreinte digitale ou utiliser Face ID.';
            status.className = 'text-muted';
            scanner.style.display = 'block';
        }

        function startBiometricScan() {
            if (navigator.credentials && navigator.credentials.get) {
                console.log('WebAuthn disponible');
            }
        }

        const simulateSuccessBtn = document.getElementById('btnSimulateBiometricSuccess');
        if (simulateSuccessBtn) {
            simulateSuccessBtn.addEventListener('click', function() {
                const icon = document.getElementById('biometricIcon');
                const status = document.getElementById('biometricStatus');
                const scanner = document.getElementById('scannerBar');

                scanner.style.display = 'none';
                icon.style.color = '#10b981';
                icon.className = 'bi bi-check-circle-fill';
                status.innerText = 'Authentification réussie. Redirection...';
                status.className = 'text-success fw-semibold';

                setTimeout(() => {
                    document.getElementById('biometricToken').value = 'mock-biometric-token';
                    document.getElementById('biometricLoginForm').submit();
                }, 1200);
            });
        }
    });
</script>
</body>
</html>
