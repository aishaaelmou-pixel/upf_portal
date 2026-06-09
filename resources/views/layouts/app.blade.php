<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UPF Portal') - Université Privée de Fès</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('upf-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        [data-theme="dark"] {
            color-scheme: dark;
            --upf-primary: #6ea8fe;
            --upf-primary-light: #8bbcff;
            --upf-primary-dark: #0b1220;
            --upf-accent: #f08ac8;
            --upf-accent-soft: rgba(240, 138, 200, 0.16);
            --upf-bg: #0f172a;
            --upf-surface: #162033;
            --upf-text: #e5edf8;
            --upf-muted: #9fb0c8;
            --upf-border: #2b3a52;
            --upf-success: #34d399;
            --upf-warning: #fbbf24;
            --upf-danger: #f87171;
            --upf-info: #38bdf8;
            --upf-teal: #2dd4bf;
            --upf-purple: #a78bfa;
            --upf-primary-soft: rgba(110, 168, 254, 0.16);
            --upf-info-soft: rgba(56, 189, 248, 0.16);
            --upf-success-soft: rgba(52, 211, 153, 0.16);
            --upf-warning-soft: rgba(251, 191, 36, 0.18);
            --upf-danger-soft: rgba(248, 113, 113, 0.16);
            --upf-teal-soft: rgba(45, 212, 191, 0.16);
            --upf-purple-soft: rgba(167, 139, 250, 0.16);
            --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.28);
            --shadow-sm: 0 8px 20px rgba(0, 0, 0, 0.28);
            --shadow-md: 0 18px 42px rgba(0, 0, 0, 0.34);
            --bs-body-bg: var(--upf-bg);
            --bs-body-color: var(--upf-text);
            --bs-border-color: var(--upf-border);
        }

        [data-theme="dark"] body,
        [data-theme="dark"] .app-shell,
        [data-theme="dark"] .main-wrapper {
            background: var(--upf-bg);
            color: var(--upf-text);
        }

        [data-theme="dark"] .sidebar,
        [data-theme="dark"] .top-header,
        [data-theme="dark"] .card-app,
        [data-theme="dark"] .stat-card,
        [data-theme="dark"] .stat-card-pro,
        [data-theme="dark"] .module-card,
        [data-theme="dark"] .smart-calendar,
        [data-theme="dark"] .platform-chatbot,
        [data-theme="dark"] .ai-assistant-widget,
        [data-theme="dark"] .heatmap-section,
        [data-theme="dark"] .analytics-section,
        [data-theme="dark"] .ai-grading-section,
        [data-theme="dark"] .modal-content,
        [data-theme="dark"] .dropdown-menu {
            background: var(--upf-surface);
            border-color: var(--upf-border);
            color: var(--upf-text);
        }

        [data-theme="dark"] .sidebar-user,
        [data-theme="dark"] .table-app thead th,
        [data-theme="dark"] .platform-chatbot-body,
        [data-theme="dark"] .ai-chat-body,
        [data-theme="dark"] .calendar-day-row,
        [data-theme="dark"] .analytics-module-card,
        [data-theme="dark"] .ai-criterion,
        [data-theme="dark"] .quick-action-btn i,
        [data-theme="dark"] .ai-result-feedback,
        [data-theme="dark"] .ai-criterion-bar,
        [data-theme="dark"] .list-group-item,
        [data-theme="dark"] .table,
        [data-theme="dark"] .table-app tbody tr,
        [data-theme="dark"] .platform-chatbot-form,
        [data-theme="dark"] .chat-message.bot .chat-bubble,
        [data-theme="dark"] .ai-message.bot .ai-message-bubble,
        [data-theme="dark"] .platform-chatbot-suggestions button,
        [data-theme="dark"] .ai-suggestion-btn,
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select,
        [data-theme="dark"] .ai-grading-textarea,
        [data-theme="dark"] .accordion-item,
        [data-theme="dark"] .accordion-button {
            background: #111827;
            color: var(--upf-text);
            border-color: var(--upf-border);
        }

        [data-theme="dark"] .text-dark,
        [data-theme="dark"] .page-heading h1,
        [data-theme="dark"] .card-app .card-head,
        [data-theme="dark"] .heatmap-section .card-head,
        [data-theme="dark"] .analytics-section .card-head,
        [data-theme="dark"] .ai-grading-title,
        [data-theme="dark"] .stat-card .stat-value,
        [data-theme="dark"] .stat-card-pro .stat-val,
        [data-theme="dark"] .analytics-module-code,
        [data-theme="dark"] .calendar-event-title,
        [data-theme="dark"] .fw-bold,
        [data-theme="dark"] .table-app tbody td,
        [data-theme="dark"] .table td,
        [data-theme="dark"] .dropdown-item,
        [data-theme="dark"] .ai-criterion-score {
            color: var(--upf-text) !important;
        }

        [data-theme="dark"] .text-muted,
        [data-theme="dark"] .stat-label,
        [data-theme="dark"] .stat-card-pro .stat-lab,
        [data-theme="dark"] .breadcrumb-bar,
        [data-theme="dark"] .breadcrumb-bar a,
        [data-theme="dark"] .calendar-event-meta,
        [data-theme="dark"] .calendar-event-time,
        [data-theme="dark"] .ai-result-label,
        [data-theme="dark"] .ai-result-feedback-title,
        [data-theme="dark"] .ai-result-feedback-text,
        [data-theme="dark"] .platform-chatbot-form input::placeholder {
            color: var(--upf-muted) !important;
        }

        [data-theme="dark"] .list-group-item:hover,
        [data-theme="dark"] .table-app tbody tr:hover,
        [data-theme="dark"] .quick-action-btn:hover,
        [data-theme="dark"] .dropdown-item:hover,
        [data-theme="dark"] .calendar-day-row:hover {
            background: #1f2937;
        }

        [data-theme="dark"] .header-icon-btn,
        [data-theme="dark"] .quick-action-btn,
        [data-theme="dark"] .demo-accounts .demo-btn,
        [data-theme="dark"] .btn-light {
            background: #111827;
            color: var(--upf-text);
            border-color: var(--upf-border);
        }

        [data-theme="dark"] .header-icon-btn:hover {
            background: #1f2937;
            color: var(--upf-primary-light);
        }

        [data-theme="dark"] .bg-light,
        [data-theme="dark"] .bg-white {
            background-color: #111827 !important;
            color: var(--upf-text) !important;
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus,
        [data-theme="dark"] .ai-grading-textarea:focus,
        [data-theme="dark"] .platform-chatbot-form input:focus {
            background: #111827;
            color: var(--upf-text);
            border-color: var(--upf-primary);
            box-shadow: 0 0 0 0.2rem rgba(110, 168, 254, 0.18);
        }

        [data-theme="dark"] .heatmap-cell[data-level="0"] { background: #334155; }
        [data-theme="dark"] #donutCenter div:first-child,
        [data-theme="dark"] .stat-card-pro .stat-val,
        [data-theme="dark"] .stat-card-pro .stat-val span,
        [data-theme="dark"] .analytics-module-avg,
        [data-theme="dark"] .ai-result-grade-big,
        [data-theme="dark"] h1,
        [data-theme="dark"] h2,
        [data-theme="dark"] h3,
        [data-theme="dark"] h4,
        [data-theme="dark"] h5,
        [data-theme="dark"] h6 {
            color: #f8fafc !important;
        }

        [data-theme="dark"] #donutCenter div:last-child,
        [data-theme="dark"] .legend-label,
        [data-theme="dark"] small,
        [data-theme="dark"] .small,
        [data-theme="dark"] .stat-card-pro .stat-lab,
        [data-theme="dark"] .stat-card .stat-label {
            color: #cbd5e1 !important;
        }

        [data-theme="dark"] .stat-card-pro .icon-box {
            background: rgba(110, 168, 254, 0.16) !important;
            color: #bfdbfe !important;
        }

        [data-theme="dark"] .stat-card-pro .icon-box.text-warning { background: rgba(251, 191, 36, 0.18) !important; color: #fde68a !important; }
        [data-theme="dark"] .stat-card-pro .icon-box.text-success { background: rgba(52, 211, 153, 0.16) !important; color: #86efac !important; }
        [data-theme="dark"] .stat-card-pro .icon-box.text-danger { background: rgba(248, 113, 113, 0.16) !important; color: #fca5a5 !important; }
        [data-theme="dark"] .stat-card-pro .icon-box.text-secondary { background: rgba(45, 212, 191, 0.16) !important; color: #99f6e4 !important; }
        .theme-toggle-btn i { pointer-events: none; }

        .app-lang-switcher {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            background: #eef4fb;
            border: 1px solid var(--upf-border);
            border-radius: 14px;
        }

        .app-lang-switcher a {
            min-width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--upf-muted);
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 850;
            border-radius: 10px;
        }

        .app-lang-switcher a.active {
            color: #fff;
            background: linear-gradient(135deg, var(--upf-primary), var(--upf-teal));
            box-shadow: 0 8px 18px rgba(43, 76, 140, 0.18);
        }

        [data-theme="dark"] .app-lang-switcher {
            background: #111827;
            border-color: var(--upf-border);
        }

        html[dir="rtl"] body,
        html[dir="rtl"] .page-heading,
        html[dir="rtl"] .breadcrumb-bar,
        html[dir="rtl"] .sidebar-nav .nav-link,
        html[dir="rtl"] .sidebar-footer .nav-link {
            text-align: right;
        }

        html[dir="rtl"] .sidebar-nav .nav-link i,
        html[dir="rtl"] .sidebar-footer .nav-link i {
            margin-left: 0.55rem;
            margin-right: 0;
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
    @stack('styles')
</head>
<body>
@php
    $user = auth()->user();
    $initials = collect(explode(' ', $user->name))->map(fn($w) => mb_substr($w,0,1))->take(2)->join('');
    $currentLocale = app()->getLocale();
    $roleTranslations = [
        'fr' => ['student' => 'Étudiant', 'professor' => 'Professeur', 'admin' => 'Administration'],
        'en' => ['student' => 'Student', 'professor' => 'Professor', 'admin' => 'Administration'],
        'ar' => ['student' => 'طالب', 'professor' => 'أستاذ', 'admin' => 'الإدارة'],
    ];
    $roleLabels = $roleTranslations[$currentLocale] ?? $roleTranslations['fr'];
    $roleLabel = $roleLabels[$user->role] ?? $user->role;
@endphp

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/upf-logo.svg') }}" alt="UPF University" class="logo-img">
            <div class="logo-text d-none d-xl-block">
                UPF Portal
                <small>{{ __('app.university_management') }}</small>
            </div>
        </div>

        <div class="sidebar-user d-flex align-items-center gap-3">
            <div class="avatar-initials d-flex align-items-center justify-content-center rounded-circle text-white fw-bold" style="width: 48px; height: 48px; background-color: var(--upf-primary); font-size: 1.1rem; flex-shrink: 0;">
                {{ $initials }}
            </div>
            <div class="text-start">
                <div class="name fw-bold" style="color: var(--upf-primary-dark); font-size: 0.95rem; line-height: 1.2;">{{ $user->name }}</div>
                <span class="role-badge mt-1" style="color: var(--upf-accent); background: var(--upf-accent-soft); font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 3px 10px; border-radius: 20px; display: inline-block;">{{ $roleLabel }}</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            @yield('sidebar')
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('profile.show') }}" class="sidebar-nav nav-link mb-2 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> {{ __('app.profile') }}
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> {{ __('app.logout') }}
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="top-header">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="menu-toggle" id="sidebarToggle" aria-label="Menu">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    @hasSection('breadcrumb')
                        <nav class="breadcrumb-bar">@yield('breadcrumb')</nav>
                    @endif
                    <div class="page-heading">
                        <h1>@yield('page-title', __('app.dashboard'))</h1>
                    </div>
                </div>
            </div>
            <div class="header-actions">
                @yield('header-actions')
                <div class="app-lang-switcher" aria-label="Langue">
                    <a href="{{ route('locale.switch', 'fr') }}" class="{{ $currentLocale === 'fr' ? 'active' : '' }}">FR</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="{{ $currentLocale === 'en' ? 'active' : '' }}">EN</a>
                    <a href="{{ route('locale.switch', 'ar') }}" class="{{ $currentLocale === 'ar' ? 'active' : '' }}">AR</a>
                </div>
                <button type="button" class="header-icon-btn theme-toggle-btn" id="themeToggle" title="{{ __('app.dark_mode') }}" aria-label="{{ __('app.change_theme') }}">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
                <a href="{{ route('notifications.index') }}" class="header-icon-btn" title="{{ __('app.notifications') }}">
                    <i class="bi bi-bell"></i>
                    @if(($unreadNotifications ?? 0) > 0)
                        <span class="badge-dot"></span>
                    @endif
                </a>
            </div>
        </header>

        <div class="page-content">
            @if(session('success'))
                <div id="flash-success" data-message="{{ session('success') }}" hidden></div>
            @endif
            @if(session('error'))
                <div id="flash-error" data-message="{{ session('error') }}" hidden></div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    window.UPF_LOCALE = @json($currentLocale);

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
    window.UPF_TRANSLATIONS = {
        en: {
            'Tableau de bord': 'Dashboard',
            'Mes notes': 'My grades',
            'Notes': 'Grades',
            'Absences': 'Absences',
            'Emploi du temps': 'Timetable',
            'Espace cours': 'Course space',
            'IA Académique': 'Academic AI',
            'Mes demandes': 'My requests',
            'Demandes': 'Requests',
            'Profil': 'Profile',
            'Mon profil': 'My profile',
            'Déconnexion': 'Log out',
            'Notifications': 'Notifications',
            'Administration': 'Administration',
            'Étudiant': 'Student',
            'Professeur': 'Professor',
            'Principal': 'Main',
            'Pédagogique': 'Academic',
            'Administratif': 'Administrative',
            'Enseignement': 'Teaching',
            'Planning': 'Planning',
            'Structure': 'Structure',
            'Suivi': 'Monitoring',
            'Utilisateurs': 'Users',
            'Approbations': 'Approvals',
            'Filières': 'Programs',
            'Groupes': 'Groups',
            'Modules': 'Modules',
            'Salles': 'Rooms',
            'Réservations': 'Reservations',
            'Justificatifs': 'Justifications',
            'Cahiers de textes': 'Lesson logs',
            'Cahier de textes': 'Lesson log',
            'Présences': 'Attendance',
            'Saisie des notes': 'Grade entry',
            'Créer': 'Create',
            'Ajouter': 'Add',
            'Modifier': 'Edit',
            'Supprimer': 'Delete',
            'Enregistrer': 'Save',
            'Annuler': 'Cancel',
            'Valider': 'Validate',
            'Rechercher': 'Search',
            'Télécharger': 'Download',
            'Retour': 'Back',
            'Détails': 'Details',
            'Statistiques': 'Statistics',
            'Aujourd’hui': 'Today',
            'Cette semaine': 'This week',
            'Ce mois': 'This month',
            'Moyenne générale': 'Overall average',
            'Modules validés': 'Validated modules',
            'Modules à risque': 'At-risk modules',
            'Total absences': 'Total absences',
            'Présences': 'Attendances',
            'Non justifiées': 'Unjustified',
            'Justifiées': 'Justified',
            'Module': 'Module',
            'Semestre': 'Semester',
            'Année': 'Year',
            'Professeur': 'Professor',
            'Cours': 'Courses',
            'Vidéos': 'Videos',
            'Annonces': 'Announcements',
            'Quiz': 'Quiz',
            'Support': 'Material',
            'Documents': 'Documents',
            'Mode sombre': 'Dark mode',
            'Mode clair': 'Light mode',
            'Changer le thème': 'Change theme',
            'Aucun résultat': 'No result',
            'Aucune donnée disponible': 'No data available'
        },
        ar: {
            'Tableau de bord': 'لوحة القيادة',
            'Mes notes': 'نقطي',
            'Notes': 'النقط',
            'Absences': 'الغيابات',
            'Emploi du temps': 'استعمال الزمن',
            'Espace cours': 'فضاء الدروس',
            'IA Académique': 'الذكاء الأكاديمي',
            'Mes demandes': 'طلباتي',
            'Demandes': 'الطلبات',
            'Profil': 'الملف الشخصي',
            'Mon profil': 'ملفي الشخصي',
            'Déconnexion': 'تسجيل الخروج',
            'Notifications': 'الإشعارات',
            'Administration': 'الإدارة',
            'Étudiant': 'طالب',
            'Professeur': 'أستاذ',
            'Principal': 'الرئيسي',
            'Pédagogique': 'بيداغوجي',
            'Administratif': 'إداري',
            'Enseignement': 'التدريس',
            'Planning': 'التخطيط',
            'Structure': 'البنية',
            'Suivi': 'المتابعة',
            'Utilisateurs': 'المستخدمون',
            'Approbations': 'الموافقات',
            'Filières': 'المسالك',
            'Groupes': 'المجموعات',
            'Modules': 'الوحدات',
            'Salles': 'القاعات',
            'Réservations': 'الحجوزات',
            'Justificatifs': 'المبررات',
            'Cahiers de textes': 'دفاتر النصوص',
            'Cahier de textes': 'دفتر النصوص',
            'Présences': 'الحضور',
            'Saisie des notes': 'إدخال النقط',
            'Créer': 'إنشاء',
            'Ajouter': 'إضافة',
            'Modifier': 'تعديل',
            'Supprimer': 'حذف',
            'Enregistrer': 'حفظ',
            'Annuler': 'إلغاء',
            'Valider': 'تأكيد',
            'Rechercher': 'بحث',
            'Télécharger': 'تحميل',
            'Retour': 'رجوع',
            'Détails': 'التفاصيل',
            'Statistiques': 'الإحصائيات',
            'Aujourd’hui': 'اليوم',
            'Cette semaine': 'هذا الأسبوع',
            'Ce mois': 'هذا الشهر',
            'Moyenne générale': 'المعدل العام',
            'Modules validés': 'الوحدات المصادق عليها',
            'Modules à risque': 'وحدات في خطر',
            'Total absences': 'مجموع الغيابات',
            'Présences': 'الحضور',
            'Non justifiées': 'غير مبررة',
            'Justifiées': 'مبررة',
            'Module': 'الوحدة',
            'Semestre': 'الفصل',
            'Année': 'السنة',
            'Professeur': 'الأستاذ',
            'Cours': 'الدروس',
            'Vidéos': 'الفيديوهات',
            'Annonces': 'الإعلانات',
            'Quiz': 'اختبارات',
            'Support': 'الدعم',
            'Documents': 'الوثائق',
            'Mode sombre': 'الوضع الداكن',
            'Mode clair': 'الوضع الفاتح',
            'Changer le thème': 'تغيير النمط',
            'Aucun résultat': 'لا توجد نتائج',
            'Aucune donnée disponible': 'لا توجد بيانات متاحة'
        }
    };

    function applyUpfTranslations() {
        const locale = window.UPF_LOCALE || 'fr';
        if (locale === 'fr') return;

        const dict = window.UPF_TRANSLATIONS[locale] || {};
        const ignored = new Set(['SCRIPT', 'STYLE', 'TEXTAREA', 'INPUT', 'OPTION', 'CODE']);
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
            acceptNode(node) {
                if (!node.nodeValue || !node.nodeValue.trim()) return NodeFilter.FILTER_REJECT;
                if (node.parentElement && ignored.has(node.parentElement.tagName)) return NodeFilter.FILTER_REJECT;
                return NodeFilter.FILTER_ACCEPT;
            }
        });

        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);

        nodes.forEach(node => {
            const original = node.nodeValue;
            const trimmed = original.trim().replace(/\s+/g, ' ');
            if (!dict[trimmed]) return;

            node.nodeValue = original.replace(trimmed, dict[trimmed]);
        });

        document.querySelectorAll('[title],[aria-label],[placeholder]').forEach(element => {
            ['title', 'aria-label', 'placeholder'].forEach(attribute => {
                const value = element.getAttribute(attribute);
                if (value && dict[value]) {
                    element.setAttribute(attribute, dict[value]);
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        applyUpfTranslations();

        const html = document.documentElement;
        const button = document.getElementById('themeToggle');
        const savedTheme = localStorage.getItem('upf-theme') || 'light';

        html.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);

        if (!button || button.dataset.themeReady === 'true') return;

        button.dataset.themeReady = 'true';
        button.addEventListener('click', function () {
            const nextTheme = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', nextTheme);
            localStorage.setItem('upf-theme', nextTheme);
            updateThemeIcon(nextTheme);
        });

        function updateThemeIcon(theme) {
            if (!button) return;

            const icon = button.querySelector('i');
            if (icon) {
                icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
            }

            const darkLabel = window.UPF_LOCALE === 'en' ? 'Dark mode' : (window.UPF_LOCALE === 'ar' ? 'الوضع الداكن' : 'Mode sombre');
            const lightLabel = window.UPF_LOCALE === 'en' ? 'Light mode' : (window.UPF_LOCALE === 'ar' ? 'الوضع الفاتح' : 'Mode clair');
            const darkAction = window.UPF_LOCALE === 'en' ? 'Enable dark mode' : (window.UPF_LOCALE === 'ar' ? 'تفعيل الوضع الداكن' : 'Activer le mode sombre');
            const lightAction = window.UPF_LOCALE === 'en' ? 'Enable light mode' : (window.UPF_LOCALE === 'ar' ? 'تفعيل الوضع الفاتح' : 'Activer le mode clair');

            button.title = theme === 'dark' ? lightLabel : darkLabel;
            button.setAttribute('aria-label', theme === 'dark' ? lightAction : darkAction);
        }
    });
</script>
@stack('scripts')
</body>
</html>
