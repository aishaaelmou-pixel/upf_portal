<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte - UPF Portal</title>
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
            --register-bg: #eef3f8;
            --register-panel: rgba(255, 255, 255, 0.92);
            --register-card: #ffffff;
            --register-soft: #f8fafc;
            --register-text: #0f172a;
            --register-muted: #64748b;
            --register-line: #dbe4ef;
            --register-primary: #155bd5;
            --register-teal: #0f766e;
        }

        [data-theme="dark"] {
            --register-bg: #101827;
            --register-panel: rgba(17, 24, 39, 0.94);
            --register-card: #172235;
            --register-soft: #111827;
            --register-text: #f8fafc;
            --register-muted: #cbd5e1;
            --register-line: #334155;
            --register-primary: #60a5fa;
            --register-teal: #2dd4bf;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--register-text);
            background:
                linear-gradient(135deg, rgba(21, 91, 213, .09), rgba(15, 118, 110, .08)),
                var(--register-bg);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .register-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(390px, .82fr) minmax(520px, 1.18fr);
            gap: 22px;
            padding: 22px;
        }

        .register-brand {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: calc(100vh - 44px);
            padding: 38px;
            color: #ffffff;
            background: linear-gradient(145deg, #101d33 0%, #1f3f74 58%, #0f766e 100%);
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 26px;
            box-shadow: 0 28px 70px rgba(15, 23, 42, .24);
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
            box-shadow: 0 16px 38px rgba(0, 0, 0, .18);
        }

        .brand-logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .brand-name {
            margin: 0;
            font-size: 1.55rem;
            font-weight: 850;
        }

        .brand-subtitle {
            margin: 2px 0 0;
            color: rgba(255, 255, 255, .78);
        }

        .brand-content h1 {
            max-width: 560px;
            margin: 0 0 16px;
            font-size: clamp(2rem, 3.6vw, 3.7rem);
            line-height: 1.04;
            font-weight: 900;
            letter-spacing: 0;
        }

        .brand-content p {
            max-width: 540px;
            margin: 0;
            color: rgba(255, 255, 255, .82);
            line-height: 1.7;
        }

        .brand-steps {
            display: grid;
            gap: 12px;
            margin: 28px 0 0;
            padding: 0;
            list-style: none;
        }

        .brand-steps li {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 14px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 16px;
        }

        .brand-steps i {
            display: grid;
            place-items: center;
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            color: #99f6e4;
            background: rgba(255, 255, 255, .12);
            border-radius: 12px;
        }

        .brand-steps strong {
            display: block;
            margin-bottom: 2px;
        }

        .brand-steps span {
            display: block;
            color: rgba(255, 255, 255, .75);
            font-size: .9rem;
        }

        .register-panel {
            position: relative;
            display: grid;
            place-items: center;
            min-height: calc(100vh - 44px);
            padding: 34px 22px;
            background: var(--register-panel);
            border: 1px solid rgba(148, 163, 184, .22);
            border-radius: 26px;
            box-shadow: 0 28px 70px rgba(15, 23, 42, .12);
        }

        .theme-register-toggle {
            position: absolute;
            top: 22px;
            right: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            color: var(--register-text);
            background: var(--register-card);
            border: 1px solid var(--register-line);
            border-radius: 14px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, .1);
        }

        .register-lang-switcher {
            position: absolute;
            top: 22px;
            left: 22px;
            display: inline-flex;
            gap: 4px;
            padding: 4px;
            background: var(--register-card);
            border: 1px solid var(--register-line);
            border-radius: 14px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, .1);
        }

        .register-lang-switcher a {
            min-width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--register-muted);
            text-decoration: none;
            font-size: .78rem;
            font-weight: 850;
            border-radius: 10px;
        }

        .register-lang-switcher a.active {
            color: #fff;
            background: linear-gradient(135deg, #155bd5, #0f766e);
        }

        .register-card {
            width: min(100%, 650px);
        }

        .register-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 7px 11px;
            color: var(--register-teal);
            background: rgba(15, 118, 110, .09);
            border: 1px solid rgba(15, 118, 110, .18);
            border-radius: 999px;
            font-size: .82rem;
            font-weight: 800;
        }

        .register-card h2 {
            margin: 0 0 8px;
            color: var(--register-text);
            font-size: 2rem;
            font-weight: 900;
        }

        .register-card p,
        .form-label,
        .text-muted {
            color: var(--register-muted) !important;
        }

        .register-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 22px;
        }

        .form-span-2 {
            grid-column: span 2;
        }

        .form-label {
            margin-bottom: 8px;
            font-weight: 800;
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
            color: var(--register-muted);
        }

        .input-group-icon .form-control,
        .input-group-icon select {
            min-height: 54px;
            padding-left: 46px;
            color: var(--register-text);
            background: var(--register-card);
            border: 1px solid var(--register-line);
            border-radius: 16px !important;
            box-shadow: 0 10px 22px rgba(15, 23, 42, .04);
            font-size: .98rem;
        }

        .input-group-icon .form-control:focus,
        .input-group-icon select:focus {
            border-color: rgba(21, 91, 213, .62);
            box-shadow: 0 0 0 4px rgba(21, 91, 213, .12);
        }

        [data-theme="dark"] select option {
            color: #f8fafc;
            background: #172235;
        }

        .toggle-password {
            z-index: 5;
            width: 42px;
            height: 42px;
            color: #2563eb !important;
            background: rgba(37, 99, 235, .1) !important;
            border: 1px solid rgba(37, 99, 235, .18) !important;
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
            background: rgba(96, 165, 250, .18) !important;
            border-color: rgba(147, 197, 253, .32) !important;
        }

        [data-theme="dark"] .toggle-password:hover {
            color: #ffffff !important;
            background: rgba(37, 99, 235, .9) !important;
            border-color: rgba(147, 197, 253, .7) !important;
        }

        .register-note {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin: 18px 0;
            padding: 13px 14px;
            color: var(--register-muted);
            background: var(--register-soft);
            border: 1px solid var(--register-line);
            border-radius: 16px;
            font-size: .9rem;
        }

        .register-note i {
            color: var(--register-primary);
        }

        .btn-upf {
            min-height: 54px;
            color: #ffffff !important;
            background: linear-gradient(135deg, #155bd5, #0f766e);
            border: 0;
            border-radius: 16px;
            box-shadow: 0 16px 32px rgba(21, 91, 213, .22);
            font-weight: 850;
        }

        .btn-upf:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 38px rgba(21, 91, 213, .28);
        }

        .text-upf-link {
            color: var(--register-primary) !important;
            font-weight: 800;
        }

        .text-danger {
            color: #ef4444 !important;
        }

        @media (max-width: 1060px) {
            .register-shell {
                grid-template-columns: 1fr;
            }

            .register-brand {
                min-height: auto;
            }

            .brand-content {
                margin-top: 60px;
            }

            .register-panel {
                min-height: auto;
            }
        }

        @media (max-width: 680px) {
            .register-shell {
                padding: 0;
                gap: 0;
            }

            .register-brand {
                display: none;
            }

            .register-panel {
                min-height: 100vh;
                padding: 78px 16px 24px;
                border: 0;
                border-radius: 0;
            }

            .theme-register-toggle {
                top: 16px;
                right: 16px;
            }

            .register-form-grid {
                grid-template-columns: 1fr;
            }

            .form-span-2 {
                grid-column: span 1;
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
<main class="register-shell">
    <section class="register-brand" aria-label="Présentation inscription">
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
            <h1>Créez votre accès universitaire.</h1>
            <p>Inscrivez-vous selon votre rôle pour accéder aux cours, notes, absences, demandes administratives et outils académiques de la plateforme.</p>

            <ul class="brand-steps">
                <li>
                    <i class="bi bi-person-check"></i>
                    <span><strong>Identité</strong>Renseignez votre nom et votre adresse email UPF.</span>
                </li>
                <li>
                    <i class="bi bi-diagram-3"></i>
                    <span><strong>Parcours</strong>Choisissez votre rôle, votre filière et votre niveau.</span>
                </li>
                <li>
                    <i class="bi bi-shield-lock"></i>
                    <span><strong>Sécurité</strong>Créez un mot de passe solide pour protéger votre espace.</span>
                </li>
            </ul>
        </div>

        <p class="brand-subtitle mb-0">Projet de Fin de Module 2025/2026</p>
    </section>

    <section class="register-panel">
        <div class="register-lang-switcher" aria-label="Langue">
            <a href="{{ route('locale.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">FR</a>
            <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
            <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">AR</a>
        </div>
        <button type="button" class="theme-register-toggle" id="themeRegisterToggle" aria-label="Changer le thème">
            <i class="bi bi-moon-stars"></i>
        </button>

        <div class="register-card">
            <span class="register-eyebrow"><i class="bi bi-person-plus"></i> Nouveau compte</span>
            <h2>Créer un compte</h2>
            <p class="mb-0">Rejoignez la plateforme universitaire de l'UPF.</p>

            <form method="POST" action="{{ route('register') }}" class="register-form-grid">
                @csrf

                <div class="form-span-2">
                    <label class="form-label" for="name">Nom complet</label>
                    <div class="input-group-icon">
                        <i class="bi bi-person"></i>
                        <input type="text" id="name" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required autofocus placeholder="Jean Dupont">
                    </div>
                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="form-span-2">
                    <label class="form-label" for="email">Adresse email</label>
                    <div class="input-group-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required placeholder="nom@upf.ma">
                    </div>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="form-label" for="registerRoleSelect">Rôle</label>
                    <div class="input-group-icon">
                        <i class="bi bi-briefcase"></i>
                        <select name="role" id="registerRoleSelect" class="form-control form-control-lg @error('role') is-invalid @enderror" required>
                            <option value="student" {{ old('role', 'student') === 'student' ? 'selected' : '' }}>Étudiant</option>
                            <option value="professor" {{ old('role') === 'professor' ? 'selected' : '' }}>Professeur</option>
                        </select>
                    </div>
                    @error('role')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div id="registerLevelDiv">
                    <label class="form-label" for="registerLevelSelect">Niveau</label>
                    <div class="input-group-icon">
                        <i class="bi bi-bar-chart-steps"></i>
                        <select name="level" id="registerLevelSelect" class="form-control form-control-lg @error('level') is-invalid @enderror">
                            @for($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}" {{ old('level') == $i ? 'selected' : '' }}>{{ $i }}{{ $i === 1 ? 'ère' : 'ème' }} année</option>
                            @endfor
                        </select>
                    </div>
                    @error('level')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="form-span-2" id="registerFiliereDiv">
                    <label class="form-label" for="registerFiliereSelect">Filière</label>
                    <div class="input-group-icon">
                        <i class="bi bi-mortarboard"></i>
                        <select name="filiere_code" id="registerFiliereSelect" class="form-control form-control-lg @error('filiere_code') is-invalid @enderror">
                            <option value="">Sélectionnez une filière</option>
                            @foreach(App\Models\Filiere::all() as $filiere)
                                <option value="{{ $filiere->code }}" {{ old('filiere_code') === $filiere->code ? 'selected' : '' }}>{{ $filiere->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('filiere_code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="form-label" for="password">Mot de passe</label>
                    <div class="input-group-icon position-relative">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" id="password" class="form-control form-control-lg pe-5" required minlength="8" placeholder="Minimum 8 caractères">
                        <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y toggle-password"
                                data-toggle-password="#password" tabindex="-1" aria-label="Afficher le mot de passe">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="form-label" for="password_confirmation">Confirmation</label>
                    <div class="input-group-icon position-relative">
                        <i class="bi bi-lock-check"></i>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg pe-5" required minlength="8" placeholder="Répétez le mot de passe">
                        <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y toggle-password"
                                data-toggle-password="#password_confirmation" tabindex="-1" aria-label="Afficher la confirmation">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-span-2 register-note">
                    <i class="bi bi-info-circle"></i>
                    <span>Après inscription, votre espace sera configuré selon le rôle, la filière et le niveau choisis.</span>
                </div>

                <div class="form-span-2">
                    <button type="submit" class="btn btn-upf w-100 btn-lg py-3 mb-3">
                        <i class="bi bi-person-plus-fill me-2"></i>S'inscrire
                    </button>
                    <p class="text-center mb-0">
                        <span class="text-muted">Déjà un compte ?</span>
                        <a href="{{ route('login') }}" class="text-decoration-none ms-1 text-upf-link">Se connecter</a>
                    </p>
                </div>
            </form>
        </div>
    </section>
</main>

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
            'Nouveau compte': 'New account',
            'Créer un compte': 'Create an account',
            "Rejoignez la plateforme universitaire de l'UPF.": 'Join the UPF university platform.',
            'Nom complet': 'Full name',
            'Adresse email': 'Email address',
            'Rôle': 'Role',
            'Étudiant': 'Student',
            'Professeur': 'Professor',
            'Niveau': 'Level',
            'Filière': 'Program',
            'Sélectionnez une filière': 'Select a program',
            'Mot de passe': 'Password',
            'Confirmation': 'Confirmation',
            'Minimum 8 caractères': 'Minimum 8 characters',
            'Répétez le mot de passe': 'Repeat the password',
            'Après inscription, votre espace sera configuré selon le rôle, la filière et le niveau choisis.': 'After registration, your space will be configured according to the selected role, program and level.',
            "S'inscrire": 'Register',
            'Déjà un compte ?': 'Already have an account?',
            'Se connecter': 'Sign in',
            'Créez votre accès universitaire.': 'Create your university access.',
            'Inscrivez-vous selon votre rôle pour accéder aux cours, notes, absences, demandes administratives et outils académiques de la plateforme.': 'Register according to your role to access courses, grades, absences, administrative requests and academic tools.',
            'Identité': 'Identity',
            'Parcours': 'Path',
            'Sécurité': 'Security'
        },
        ar: {
            'Nouveau compte': 'حساب جديد',
            'Créer un compte': 'إنشاء حساب',
            "Rejoignez la plateforme universitaire de l'UPF.": 'انضم إلى المنصة الجامعية لجامعة UPF.',
            'Nom complet': 'الاسم الكامل',
            'Adresse email': 'البريد الإلكتروني',
            'Rôle': 'الدور',
            'Étudiant': 'طالب',
            'Professeur': 'أستاذ',
            'Niveau': 'المستوى',
            'Filière': 'المسلك',
            'Sélectionnez une filière': 'اختر المسلك',
            'Mot de passe': 'كلمة المرور',
            'Confirmation': 'التأكيد',
            'Minimum 8 caractères': '8 أحرف على الأقل',
            'Répétez le mot de passe': 'أعد كتابة كلمة المرور',
            'Après inscription, votre espace sera configuré selon le rôle, la filière et le niveau choisis.': 'بعد التسجيل، سيتم إعداد فضائك حسب الدور والمسلك والمستوى المختار.',
            "S'inscrire": 'إنشاء حساب',
            'Déjà un compte ?': 'لديك حساب بالفعل؟',
            'Se connecter': 'تسجيل الدخول',
            'Créez votre accès universitaire.': 'أنشئ ولوجك الجامعي.',
            'Inscrivez-vous selon votre rôle pour accéder aux cours, notes, absences, demandes administratives et outils académiques de la plateforme.': 'سجل حسب دورك للوصول إلى الدروس والنقط والغيابات والطلبات الإدارية والأدوات الأكاديمية.',
            'Identité': 'الهوية',
            'Parcours': 'المسار',
            'Sécurité': 'الأمان'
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

    document.addEventListener('DOMContentLoaded', function() {
        applyAuthTranslations();

        const themeToggle = document.getElementById('themeRegisterToggle');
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
                setTheme(document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
            });
        }

        document.addEventListener('click', function(event) {
            const toggleBtn = event.target.closest('[data-toggle-password]');
            if (!toggleBtn) {
                return;
            }

            event.preventDefault();
            const target = document.querySelector(toggleBtn.getAttribute('data-toggle-password'));
            const icon = toggleBtn.querySelector('i');

            if (!target || !icon) {
                return;
            }

            const shouldShow = target.type === 'password';
            target.type = shouldShow ? 'text' : 'password';
            icon.classList.toggle('bi-eye', !shouldShow);
            icon.classList.toggle('bi-eye-slash', shouldShow);
        });

        const roleSelect = document.getElementById('registerRoleSelect');
        const filiereDiv = document.getElementById('registerFiliereDiv');
        const levelDiv = document.getElementById('registerLevelDiv');

        function toggleFiliereLevel() {
            const role = roleSelect.value;
            filiereDiv.style.display = 'block';
            levelDiv.style.display = role === 'student' ? 'block' : 'none';
        }

        roleSelect.addEventListener('change', toggleFiliereLevel);
        toggleFiliereLevel();
    });
</script>
</body>
</html>
